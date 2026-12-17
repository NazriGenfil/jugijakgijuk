<section class="panel passenger-panel" data-step="3" hidden>
    <p class="eyebrow">Detail penumpang</p><h2>Isi data penumpang</h2>
    <p>Pastikan data sesuai dengan kartu identitas.</p>
    <div id="passengers" data-previous="{{ json_encode(old('passengers', [])) }}"></div>
    <template id="passenger-template">
        <div class="passenger-form">
            <div class="passenger-title"><span></span><div><b></b><small></small></div></div>
            <input type="hidden" data-field="seat_number">
            <div class="form-grid three">
                <label>Nama lengkap<input data-field="passenger_name" placeholder="Sesuai identitas" maxlength="100" required></label>
                <label>Tanggal lahir<input data-field="birth_date" type="date" max="{{ today()->toDateString() }}" required></label>
                <label>Jenis kelamin<select data-field="gender"><option>Laki-laki</option><option>Perempuan</option></select></label>
            </div>
        </div>
    </template>
</section>
