<div class="overlay" id="modalHealth">
  <div class="modal" style="max-width:460px">
    <header><span class="mt">Form Cek Kesehatan</span><span class="x" onclick="closeModal('modalHealth')">✕</span></header>
    <form method="POST" action="{{ url('health-checks') }}">
      @csrf
      <input type="hidden" name="_method" value="PUT" disabled>
      <input type="hidden" name="_edit_id" value="">
      <input type="hidden" name="_form" value="health">
      <div class="body">
        <label>Siswa</label>
        <select name="student_id" required>
          <option value="">-- Pilih siswa --</option>
          @foreach($students as $s)
            <option value="{{ $s->id }}" @selected(old('student_id') == $s->id)>{{ $s->nama }}</option>
          @endforeach
        </select>
        <label>Tanggal</label>
        <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required>

        <div class="row2">
          <div><label>Tinggi (cm)</label><input type="number" step="0.1" name="tinggi" value="{{ old('tinggi') }}" required></div>
          <div><label>Berat (kg)</label><input type="number" step="0.1" name="berat" value="{{ old('berat') }}" required></div>
        </div>
        <p class="prev" data-p="imt">IMT: -</p>

        <div class="row2">
          <div><label>Tensi atas (sistolik)</label><input type="number" name="sistolik" value="{{ old('sistolik') }}"></div>
          <div><label>Tensi bawah (diastolik)</label><input type="number" name="diastolik" value="{{ old('diastolik') }}"></div>
        </div>
        <p class="prev" data-p="tensi">Tensi: -</p>

        <div class="row2">
          <div><label>Asam urat (mg/dL)</label><input type="number" step="0.1" name="asam_urat" value="{{ old('asam_urat') }}"></div>
          <div><label>Hemoglobin (g/dL)</label><input type="number" step="0.1" name="hemoglobin" value="{{ old('hemoglobin') }}"></div>
        </div>
        <p class="prev" data-p="asam_urat">Asam urat: -</p>
        <p class="prev" data-p="hemoglobin">Hemoglobin: -</p>

        <div class="row2">
          <div><label>Gula darah (mg/dL)</label><input type="number" name="gula_darah" value="{{ old('gula_darah') }}"></div>
          <div><label>Jenis</label>
            <select name="jenis_gula">
              <option value="">--</option>
              <option value="Puasa" @selected(old('jenis_gula')=='Puasa')>Puasa</option>
              <option value="Sewaktu" @selected(old('jenis_gula')=='Sewaktu')>Sewaktu</option>
            </select>
          </div>
        </div>
        <p class="prev" data-p="gula">Gula darah: -</p>

        <label>Catatan</label>
        <input type="text" name="catatan" value="{{ old('catatan') }}">
        <p class="hint">Hasil hanya skrining awal, bukan diagnosis. Nilai abnormal sebaiknya dirujuk ke dokter atau puskesmas.</p>
      </div>
      <footer>
        <button type="button" class="btn-g" onclick="closeModal('modalHealth')">Batal</button>
        <button class="btn-p">Simpan</button>
      </footer>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const f = document.querySelector('#modalHealth form');
  const out = k => f.parentElement.querySelector('[data-p="'+k+'"]');
  const num = n => { const v = parseFloat(f.elements[n].value); return isNaN(v) ? null : v; };
  const col = ['#4ade80','#fbbf24','#fb923c','#f87171'];
  function show(k, label, txt, lv){
    const el = out(k);
    el.textContent = txt === null ? label + ': -' : label + ': ' + txt;
    el.style.color = txt === null ? '' : col[lv];
  }
  function upd(){
    const t = num('tinggi'), b = num('berat');
    if (t && b) {
      const i = b / Math.pow(t/100, 2);
      const lv = i < 18.5 ? 1 : i < 25 ? 0 : i < 30 ? 2 : 3;
      show('imt','IMT', i.toFixed(1)+' ('+['Normal','Kurus','Gemuk','Obesitas'][i<18.5?1:i<25?0:i<30?2:3]+')', lv);
    } else show('imt','IMT',null);

    const s = num('sistolik'), d = num('diastolik');
    if (s && d) {
      let r = ['Normal',0];
      if (s<90||d<60) r=['Rendah',1]; else if (s>=140||d>=90) r=['Hipertensi',3]; else if (s>=120||d>=80) r=['Pra-hipertensi',2];
      show('tensi','Tensi', s+'/'+d+' mmHg ('+r[0]+')', r[1]);
    } else show('tensi','Tensi',null);

    const u = num('asam_urat');
    if (u !== null) { const r = u<2.4?['Rendah',1]:u>7?['Tinggi',3]:['Normal',0]; show('asam_urat','Asam urat', u+' ('+r[0]+')', r[1]); }
    else show('asam_urat','Asam urat',null);

    const h = num('hemoglobin');
    if (h !== null) { const r = h<12?['Rendah (anemia)',3]:h>16?['Tinggi',2]:['Normal',0]; show('hemoglobin','Hemoglobin', h+' ('+r[0]+')', r[1]); }
    else show('hemoglobin','Hemoglobin',null);

    const g = num('gula_darah'), j = f.elements['jenis_gula'].value;
    if (g && j) {
      let r;
      if (g<70) r=['Rendah',1];
      else if (j==='Puasa') r = g<100?['Normal',0]:g<126?['Pra-diabetes',2]:['Tinggi',3];
      else r = g<140?['Normal',0]:g<200?['Pra-diabetes',2]:['Tinggi',3];
      show('gula','Gula darah', g+' mg/dL ('+r[0]+')', r[1]);
    } else show('gula','Gula darah',null);
  }
  f.addEventListener('input', upd); f.addEventListener('change', upd);
  const orig = window.openForm;
  window.openForm = function(id, item){ orig(id, item); if (id === 'modalHealth') upd(); };
});
</script>