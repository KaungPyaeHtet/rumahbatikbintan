"""Build canvas-only SVGs with round joins and short, visible junction repairs.

Original information-page drawings stay unchanged. Only nearby stroke endpoints
pointing towards another stroke are joined; intentional open outlines stay open.
The canvas Dugong stamp omits its frame and orientation label and closes the
bottom-right leaf junction so the leaf can be coloured as an enclosed region.
The Mangrove stamp keeps its original details and open root tips, adding only
the reviewed leaf stems and short connections across canopy/trunk breaks.
Uses Python's standard library; rerun after replacing a source motif SVG.
"""
from pathlib import Path
import math
import re
import xml.etree.ElementTree as ET

ROOT = Path(__file__).resolve().parents[1]
NS = 'http://www.w3.org/2000/svg'
ET.register_namespace('', NS)
IDENTITY = (1, 0, 0, 1, 0, 0)


def transform(p, matrix):
    a, b, c, d, e, f = matrix
    return (a*p[0] + c*p[1] + e, b*p[0] + d*p[1] + f)


def multiply(a, b):
    return (a[0]*b[0]+a[2]*b[1], a[1]*b[0]+a[3]*b[1],
            a[0]*b[2]+a[2]*b[3], a[1]*b[2]+a[3]*b[3],
            a[0]*b[4]+a[2]*b[5]+a[4], a[1]*b[4]+a[3]*b[5]+a[5])


def matrix_for(value):
    result = IDENTITY
    for name, arguments in re.findall(r'([a-zA-Z]+)\(([^)]+)\)', value):
        numbers = [float(v) for v in re.findall(r'[-+]?(?:\d*\.\d+|\d+)(?:[eE][-+]?\d+)?', arguments)]
        if name == 'matrix':
            item = tuple(numbers)
        elif name == 'scale':
            item = (numbers[0], 0, 0, numbers[-1], 0, 0)
        elif name == 'translate':
            item = (1, 0, 0, 1, numbers[0], numbers[1] if len(numbers) > 1 else 0)
        else:
            raise ValueError(f'Unsupported transform: {name}')
        result = multiply(result, item)
    return result


def flatten_path(data):
    tokens = re.findall(r'[a-zA-Z]|[-+]?(?:\d*\.\d+|\d+)(?:[eE][-+]?\d+)?', data)
    i = 0
    command = None
    point = (0, 0)
    start = point
    control = None
    points = []
    closed = False
    while i < len(tokens):
        if tokens[i].isalpha():
            command = tokens[i]
            i += 1
        lower = command.lower()
        relative = command.islower()
        if lower == 'z':
            points.append(start)
            point = start
            closed = True
            command = None
            control = None
            continue
        count = {'m': 2, 'l': 2, 'h': 1, 'v': 1, 'c': 6, 's': 4}.get(lower)
        if count is None:
            raise ValueError(f'Unsupported path command: {command}')
        args = [float(v) for v in tokens[i:i+count]]
        i += count
        def coord(x, y):
            return (x+point[0], y+point[1]) if relative else (x, y)
        if lower in ('m', 'l'):
            target = coord(*args)
        elif lower == 'h':
            target = ((point[0]+args[0]) if relative else args[0], point[1])
        elif lower == 'v':
            target = (point[0], (point[1]+args[0]) if relative else args[0])
        else:
            if lower == 'c':
                c1, c2, target = coord(*args[:2]), coord(*args[2:4]), coord(*args[4:])
            else:
                c1 = (2*point[0]-control[0], 2*point[1]-control[1]) if control else point
                c2, target = coord(*args[:2]), coord(*args[2:])
            length = math.dist(point, c1)+math.dist(c1, c2)+math.dist(c2, target)
            for step in range(1, max(2, math.ceil(length / 0.15))+1):
                t = step / max(2, math.ceil(length / 0.15))
                u = 1-t
                points.append(tuple(u**3*point[c]+3*u*u*t*c1[c]+3*u*t*t*c2[c]+t**3*target[c] for c in (0, 1)))
            control = c2
        if lower not in ('c', 's'):
            control = None
            points.append(target)
        if lower == 'm':
            if len(points) > 1:
                raise ValueError('Multiple subpaths need separate endpoint handling')
            start = target
            command = 'l' if relative else 'L'
        point = target
    return points, closed


def collect_geometry(root):
    shapes = []
    def walk(element, matrix=IDENTITY, inherited=None):
        inherited = {**(inherited or {}), **element.attrib}
        matrix = multiply(matrix, matrix_for(element.get('transform', '')))
        tag = element.tag.split('}')[-1]
        if tag in ('defs', 'clipPath', 'style'):
            return
        width = float(inherited.get('stroke-width', 1))
        width *= math.hypot(matrix[0], matrix[1])
        points, closed = [], False
        if tag == 'path':
            points, closed = flatten_path(element.get('d', ''))
        elif tag in ('circle', 'ellipse'):
            cx, cy = float(element.get('cx', 0)), float(element.get('cy', 0))
            rx, ry = float(element.get('r', element.get('rx', 0))), float(element.get('r', element.get('ry', 0)))
            steps = max(24, math.ceil(2*math.pi*max(rx, ry)/0.15))
            points = [(cx+rx*math.cos(i/steps*2*math.pi), cy+ry*math.sin(i/steps*2*math.pi)) for i in range(steps+1)]
            closed = True
        if len(points) > 1:
            shapes.append({'points': [transform(p, matrix) for p in points], 'width': width,
                           'open': not closed and inherited.get('stroke', 'none') != 'none'})
        for child in element:
            walk(child, matrix, inherited)
    walk(root)
    return shapes


def projection(p, a, b):
    dx, dy = b[0]-a[0], b[1]-a[1]
    t = max(0, min(1, ((p[0]-a[0])*dx+(p[1]-a[1])*dy)/(dx*dx+dy*dy))) if dx or dy else 0
    return (a[0]+t*dx, a[1]+t*dy)


def junctions(shapes):
    # Spatial indexing keeps dense trees and shell details cheap to inspect.
    cells = {}
    cell_size = 8
    for index, shape in enumerate(shapes):
        for a, b in zip(shape['points'], shape['points'][1:]):
            for x in range(math.floor(min(a[0], b[0])/cell_size), math.floor(max(a[0], b[0])/cell_size)+1):
                for y in range(math.floor(min(a[1], b[1])/cell_size), math.floor(max(a[1], b[1])/cell_size)+1):
                    cells.setdefault((x, y), []).append((index, a, b))
    bridges = []
    for index, shape in enumerate(shapes):
        if not shape['open']:
            continue
        for point, neighbour in [(shape['points'][0], shape['points'][1]), (shape['points'][-1], shape['points'][-2])]:
            length = math.dist(point, neighbour)
            if not length:
                continue
            direction = ((point[0]-neighbour[0])/length, (point[1]-neighbour[1])/length)
            best = None
            covered = False
            for x in range(math.floor(point[0]/cell_size)-2, math.floor(point[0]/cell_size)+3):
                for y in range(math.floor(point[1]/cell_size)-2, math.floor(point[1]/cell_size)+3):
                    for other, a, b in cells.get((x, y), []):
                        if other == index:
                            continue
                        target = projection(point, a, b)
                        distance = math.dist(point, target)
                        half_width = (shape['width']+shapes[other]['width'])/2
                        if distance <= half_width * 0.95:
                            covered = True
                        # Repair a small tracing break, never a broad opening or
                        # a nearby parallel line beside a curl's intentional end.
                        reach = min(7, half_width+min(shape['width'], shapes[other]['width'])*0.9)
                        if distance <= half_width*0.95 or distance > reach:
                            continue
                        alignment = ((target[0]-point[0])*direction[0]+(target[1]-point[1])*direction[1])/distance
                        if alignment < 0.85:
                            continue
                        if best is None or distance < best[0]:
                            best = (distance, target, min(shape['width'], shapes[other]['width']))
            if best and not covered:
                distance, target, width = best
                control = (point[0]+direction[0]*distance/3, point[1]+direction[1]*distance/3)
                bridges.append((point, control, target, width))
    return bridges


def connect_mangrove_canopy(root):
    artwork = root.find(f'{{{NS}}}g')
    if artwork is None or artwork.get('transform') != 'scale(6.4)' or len(artwork) != 218:
        raise ValueError('The Mangrove artwork changed; review its canopy connections before regenerating.')
    nodes = list(artwork)
    geometry = {}
    for index, node in enumerate(nodes):
        if node.tag == f'{{{NS}}}path':
            geometry[index] = [(x * 6.4, y * 6.4) for x, y in flatten_path(node.get('d'))[0]]
    # Source path, endpoint, supporting branch, and optional attachment location.
    # All coordinates are above the roots; bottom root geometry is untouched.
    connections = [
        (87, 0, 83, (164, 66)),       # Left tree: top leaf.
        (85, 0, 83, (164, 108)),      # Left tree: detached diagonal leaf.
        (165, 0, 1, (206, 120)),      # Left tree: outward-facing upper leaf.
        (1, 0, 158, None), (2, 0, 159, None),
        (3, 0, 5, None), (4, 0, 154, None), (154, 0, 157, None),
        (63, -1, 60, None),          # Right tree: upper two-leaf sprig.
        (81, 0, 60, None),
        (66, -1, 58, None), (68, 0, 66, None), (70, -1, 66, None),
        (57, -1, 58, None),
        (31, 0, 26, None), (32, -1, 27, None),
        (39, 0, 12, None), (40, 0, 12, None),
        (47, 0, 53, None), (49, 0, 53, None), (51, 0, 53, None),
        (79, 0, 60, None),
    ]
    group = ET.SubElement(root, f'{{{NS}}}g', {
        'fill': 'none', 'stroke': '#8B5A2B',
        'stroke-linecap': 'round', 'stroke-linejoin': 'round',
        'data-mangrove-connections': 'true',
    })
    for source, end, target, attachment in connections:
        point = geometry[source][end]
        probe = attachment or point
        line = geometry[target]
        candidates = [projection(probe, a, b) for a, b in zip(line, line[1:])]
        destination = min(candidates, key=lambda candidate: math.dist(probe, candidate))
        width = min(float(nodes[source].get('stroke-width')), float(nodes[target].get('stroke-width'))) * 6.4
        if math.dist(point, destination) <= width * 0.8:
            continue
        dy = destination[1] - point[1]
        control1 = (point[0], point[1] + dy * 0.6)
        control2 = (destination[0], destination[1] - dy * 0.2)
        def pair(p):
            return f'{p[0]:.4f} {p[1]:.4f}'
        ET.SubElement(group, f'{{{NS}}}path', {
            'd': f'M{pair(point)} C{pair(control1)} {pair(control2)} {pair(destination)}',
            'stroke-width': f'{width:.4f}',
            'data-attachment': f'{source}-{end}-{target}',
        })


def apply_canvas_edits(root, motif):
    if motif == 'mangrove':
        connect_mangrove_canopy(root)
        return
    if motif != 'dugong':
        return
    corners = {('41.41', '38.57'), ('490.8', '43.98'), ('489.9', '480.2'), ('40.65', '480.2')}
    for node in list(root):
        tag = node.tag.split('}')[-1]
        # Thin grey paths are the outer frame and the handwritten BAWAH label.
        if (tag == 'path' and node.get('stroke') == '#151515') or (
            tag == 'circle' and (node.get('cx'), node.get('cy')) in corners
        ):
            root.remove(node)
    paths = [node for node in root if node.tag == f'{{{NS}}}path']
    outer = next((node for node in paths if node.get('d', '').startswith('m443.1 377.2')), None)
    inner = next((node for node in paths if node.get('d', '').startswith('m443.2 377.3')), None)
    if outer is None or inner is None:
        raise ValueError('The Dugong leaf artwork changed; review its canvas closure before regenerating.')
    end_outer = flatten_path(outer.get('d'))[0][-1]
    end_inner = flatten_path(inner.get('d'))[0][-1]
    control_outer = (end_outer[0] + (end_inner[0] - end_outer[0]) * 2 / 3, end_outer[1])
    control_inner = (end_inner[0], end_inner[1] + (end_outer[1] - end_inner[1]) * 2 / 3)
    def pair(point):
        return f'{point[0]:.4f} {point[1]:.4f}'
    ET.SubElement(root, f'{{{NS}}}path', {
        'd': f'M{pair(end_outer)} C{pair(control_outer)} {pair(control_inner)} {pair(end_inner)}',
        'fill': 'none', 'stroke': '#70452B', 'stroke-width': outer.get('stroke-width'),
        'data-dugong-leaf-closure': 'true',
    })


def main():
    output = ROOT/'public/assets/batik-canvas'
    output.mkdir(exist_ok=True)
    for source in sorted((ROOT/'public/assets/batik-guide').glob('motif-*.svg')):
        root = ET.parse(source).getroot()
        apply_canvas_edits(root, source.stem.removeprefix('motif-'))
        shapes = collect_geometry(root)
        bridges = junctions(shapes)
        root.set('stroke-linecap', 'round')
        root.set('stroke-linejoin', 'round')
        group = ET.SubElement(root, f'{{{NS}}}g', {'fill': 'none', 'stroke': '#7b4b2a', 'data-wax-junctions': 'true'})
        for point, control, target, width in bridges:
            def pair(p): return f'{p[0]:.4f} {p[1]:.4f}'
            ET.SubElement(group, f'{{{NS}}}path', {'d': f'M{pair(point)} Q{pair(control)} {pair(target)}', 'stroke-width': f'{width:.4f}'})
        ET.indent(root, space='  ')
        ET.ElementTree(root).write(output/source.name, encoding='unicode', xml_declaration=False)
        print(f'{source.name}: round caps and joins; {len(bridges)} short visible junction repairs')


if __name__ == '__main__':
    main()
