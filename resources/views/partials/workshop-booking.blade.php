<div class="modal fade" id="workshopBookingModal" tabindex="-1" aria-hidden="true" aria-labelledby="workshopBookingTitle">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <div><p class="text-uppercase fw-bold text-muted small mb-1">{{ __('Workshop membatik') }}</p><h5 id="workshopBookingTitle" class="modal-title fw-bold">{{ __('Permintaan Reservasi') }}</h5></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
            </div>
            <div class="modal-body p-4">
                <p class="small mb-3"><a id="ws_workshop_details" class="workshop-details-link" href="{{ \App\Support\SiteLanguage::route('public.home').'#workshop' }}">{{ __('Lihat pilihan workshop →') }}</a></p>
                <p class="small text-muted">{{ __('Harga berlaku per orang (per pax). Tim akan mengonfirmasi harga dan jadwal melalui WhatsApp.') }}</p>
                <form id="workshopFormSubmit" data-reservation-url="{{ route('public.reservation.store') }}" data-whatsapp="{{ $cleanWa }}">
                    <div class="mb-3">
                        <label for="ws_package" class="form-label small fw-bold">{{ __('Paket workshop') }}</label>
                        <select id="ws_package" class="form-select" required>
                            @foreach($workshopPackages as $package)
                            <option value="{{ $package['id'] }}" data-max-participants="{{ $package['max_participants'] }}">{{ __($package['name']) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3" id="ws_fabric_group" hidden>
                        <label for="ws_fabric" class="form-label small fw-bold">{{ __('Format kain rombongan') }}</label>
                        <select id="ws_fabric" class="form-select" disabled aria-describedby="ws_fabric_help">
                            <option value="">{{ __('Pilih format kain') }}</option>
                            @foreach(\App\Support\WorkshopContent::fabricOptions() as $format => $label)
                            <option value="{{ $format }}">{{ __($label) }}</option>
                            @endforeach
                        </select>
                        <p id="ws_fabric_help" class="small text-muted mt-2">{{ __('Ukuran kain bersama dan pengaturan hasil karya akan dikonfirmasi oleh tim.') }}</p>
                    </div>
                    <div class="mb-3"><label for="ws_name" class="form-label small fw-bold">{{ __('Nama peserta / rombongan') }}</label><input type="text" id="ws_name" class="form-control" autocomplete="name" minlength="3" maxlength="100" required></div>
                    <div class="mb-3"><label for="ws_phone" class="form-label small fw-bold">{{ __('Nomor WhatsApp aktif') }}</label><input type="tel" id="ws_phone" class="form-control" autocomplete="tel" minlength="8" maxlength="20" required></div>
                    <div class="row g-3">
                        <div class="col-sm-6"><label for="ws_date" class="form-label small fw-bold">{{ __('Rencana tanggal datang') }}</label><input type="date" id="ws_date" class="form-control" required></div>
                        <div class="col-sm-6"><label for="ws_participants" class="form-label small fw-bold">{{ __('Jumlah peserta') }}</label><input type="number" id="ws_participants" class="form-control" value="2" min="1" max="1000" step="1" required aria-describedby="ws_participant_help"></div>
                    </div>
                    <p id="ws_participant_help" class="small text-muted mt-2"></p>
                    <button type="submit" class="btn w-100 mt-3 fw-semibold text-white workshop-submit">{{ __('Kirim permintaan & lanjut ke WhatsApp') }}</button>
                    <p class="workshop-booking-feedback" id="ws_error" role="alert" hidden></p>
                    <p class="workshop-booking-feedback" id="ws_status" role="status" hidden></p>
                    <a id="ws_whatsapp_link" class="btn btn-outline-success w-100 mt-2" target="_blank" rel="noopener noreferrer" hidden>{{ __('Lanjutkan di WhatsApp →') }}</a>
                </form>
                <noscript><p class="small mt-3">{{ __('Hubungi') }} <a href="https://wa.me/{{ $cleanWa }}" target="_blank" rel="noopener noreferrer">{{ __('WhatsApp Rumah Batik Bintan') }}</a> {{ __('untuk reservasi.') }}</p></noscript>
            </div>
        </div>
    </div>
</div>
