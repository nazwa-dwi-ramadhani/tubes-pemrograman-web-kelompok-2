function makeDb(){
  const K='rm-data',subs=[];
  const ls=()=>{try{return JSON.parse(localStorage.getItem(K))||{}}catch(e){return{}}};
  const put=d=>{localStorage.setItem(K,JSON.stringify(d));subs.forEach(f=>f())};
  const col=name=>{
    let ord=null;
    const c={
      orderBy(f,dir){ord=[f,dir];return c},
      onSnapshot(cb){
        const run=()=>{
          const a=Object.entries(ls()[name]||{}).map(([id,v])=>({id,data:()=>v}));
          if(ord)a.sort((x,y)=>(ord[1]==='desc'?-1:1)*((x.data()[ord[0]]||0)-(y.data()[ord[0]]||0)));
          cb({docs:a});
        };
        subs.push(run);run();
      },
      async add(v){const d=ls();d[name]=d[name]||{};d[name][Date.now().toString(36)+Math.random().toString(36).slice(2,6)]=v;put(d)}
    };
    return c;
  };
  return{
    collection:col,
    doc(path){const[n,id]=path.split('/');return{
      async set(v){const d=ls();d[n]=d[n]||{};d[n][id]=v;put(d)},
      async update(v){const d=ls();d[n]=d[n]||{};d[n][id]={...d[n][id],...v};put(d)},
      async delete(){const d=ls();if(d[n])delete d[n][id];put(d)}
    }}
  };
}

const ADMIN={email:'admin@sekolah.id',nama:'Administrator',role:'admin',hash:'606b4205e6a4b532f99a05b82d45ec2c8688ed72d791876b18ec520722a4f80b'};
const $=s=>document.querySelector(s);
const esc=s=>String(s==null?'':s).replace(/[&<>"]/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const hue=s=>{let h=0;for(const c of String(s))h=(h*31+c.charCodeAt(0))%360;return h};
const L={siswa:'Siswa',guru:'Guru',admin:'Admin'};
let db=null,accts={},mats=[],qz=[],hs=[],kForm=null,taking=null,result=null,hasilFor=null,cur=null,authTab='login',tab='home',mapel='Semua',q='',form=null,loaded=0,failed=false,msg='';

const hash=async(e,p)=>[...new Uint8Array(await crypto.subtle.digest('SHA-256',new TextEncoder().encode('rm1:'+e+':'+p)))].map(x=>x.toString(16).padStart(2,'0')).join('');
const save=e=>{try{sessionStorage.setItem('rm-user',e||'')}catch(x){}};
const saved=()=>{try{return sessionStorage.getItem('rm-user')||''}catch(x){return''}};
const canEdit=m=>cur&&(cur.role==='admin'||m.authorEmail===cur.email);
const empty=t=>`<div class="text-center text-body-secondary border rounded bg-body p-5">${t}</div>`;
const title=t=>`<h2 class="h3 fw-bold mb-3">${t}</h2>`;

async function init(){
  setTimeout(()=>{if(loaded<15){failed=true;render()}},10000);
  try{
    db=makeDb();
    db.collection('accounts').onSnapshot(s=>{accts={};s.docs.forEach(d=>accts[d.id]=d.data());loaded|=1;restore();render()});
    db.collection('materi').orderBy('createdAt','desc').onSnapshot(s=>{mats=s.docs.map(d=>({id:d.id,...d.data()}));loaded|=2;render()});
    db.collection('kuis').orderBy('createdAt','desc').onSnapshot(s=>{qz=s.docs.map(d=>({id:d.id,...d.data()}));loaded|=4;render()});
    db.collection('hasil').onSnapshot(s=>{hs=s.docs.map(d=>({id:d.id,...d.data()}));loaded|=8;render()});
  }catch(e){failed=true;render()}
}
function restore(){
  const e=saved();if(!e)return;
  if(e===ADMIN.email){cur=ADMIN;return}
  if(accts[e])cur={...accts[e],email:e};else if(cur&&cur.role!=='admin')cur=null;
}

function render(){
  const a=$('#app'),nv=$('#nav');
  $('#who').innerHTML=cur?esc(cur.nama)+`<span class="badge text-bg-primary ms-2">${L[cur.role]}</span>`:'';
  $('#out').hidden=!cur;
  if(failed&&loaded<15&&!cur){nv.hidden=true;a.innerHTML=empty('Data belum bisa dimuat. Muat ulang halaman.');return}
  if(loaded<15){nv.hidden=true;a.innerHTML=empty('Memuat…');return}
  if(!cur){nv.hidden=true;a.innerHTML=authView();return}
  const tabs=cur.role==='siswa'?[['home','Materi saya'],['kuis','Kuis']]:cur.role==='guru'?[['home','Beranda guru'],['tambah',form&&form.id?'Ubah materi':'Tambah materi'],['semua','Semua materi'],['kuis','Soal &amp; kuis']]:[['home','Semua materi'],['pengguna','Pengguna'],['kuis','Kuis']];
  if(!tabs.some(t=>t[0]===tab))tab='home';
  nv.hidden=tabs.length<2;
  nv.innerHTML=tabs.map(t=>`<li class="nav-item"><button class="nav-link${tab===t[0]?' active':''}" data-t="${t[0]}">${t[1]}</button></li>`).join('');
  a.innerHTML=tab==='tambah'?formView():tab==='kuis'?kuisView():tab==='pengguna'?usersView():cur.role==='siswa'?studentHome():cur.role==='guru'&&tab==='home'?teacherHome():listView(mats,'Semua materi',true);
}

function authView(){
  const reg=authTab==='register';
  return `<div class="card shadow-sm mx-auto mt-3" style="max-width:440px"><div class="card-body p-4">
  <h2 class="h3 fw-bold">${reg?'Buat akun':'Masuk'}</h2>
  <p class="text-body-secondary">${reg?'Daftar sebagai siswa atau guru, lalu masuk dengan email dan kata sandi.':'Masuk untuk melihat materi pelajaran.'}</p>
  <form id="af" class="vstack gap-3">
   ${reg?'<div><label class="form-label">Nama lengkap</label><input class="form-control" name="nama" required autocomplete="name"></div>':''}
   <div><label class="form-label">Email</label><input class="form-control" name="email" type="email" required autocomplete="email"></div>
   <div><label class="form-label">Kata sandi</label><input class="form-control" name="pw" type="password" required minlength="6" autocomplete="${reg?'new-password':'current-password'}"></div>
   ${reg?`<div><div class="form-label">Daftar sebagai</div><div class="btn-group w-100">
     <input type="radio" class="btn-check" name="role" id="r-siswa" value="siswa" checked><label class="btn btn-outline-primary" for="r-siswa">Siswa</label>
     <input type="radio" class="btn-check" name="role" id="r-guru" value="guru"><label class="btn btn-outline-primary" for="r-guru">Guru</label></div></div>`:''}
   <div class="text-danger small" role="alert">${esc(msg)}</div>
   <button class="btn btn-primary fw-semibold" type="submit">${reg?'Daftar':'Masuk'}</button>
  </form>
  <button class="btn btn-link p-0 mt-3" data-a="${reg?'login':'register'}">${reg?'Sudah punya akun? Masuk':'Belum punya akun? Daftar'}</button>
  </div></div>`;
}

function cards(list,manage){
  if(!list.length)return empty('Belum ada materi yang cocok.');
  return '<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-3">'+list.map(m=>`<div class="col"><div class="card h-100"><div class="card-body d-flex flex-column">
   <span class="mapel align-self-start" style="--h:${hue(m.mapel||'')}">${esc(m.mapel)}</span>
   <h3 class="card-title mt-3">${esc(m.judul)}</h3>
   <div class="meta mb-3"><span class="fw-semibold">Kelas ${esc(m.kelas)}</span><span class="text-body-secondary"> · oleh ${esc(m.authorName||'Guru')}</span></div>
   ${m.isi?`<details class="mb-2"><summary class="text-primary fw-semibold">Baca materi</summary><p class="mt-2 mb-0" style="white-space:pre-wrap">${esc(m.isi)}</p></details>`:''}
   ${/^https?:\/\//.test(m.link||'')?`<a class="mb-2 fw-semibold" href="${esc(m.link)}" target="_blank" rel="noopener">Buka tautan materi</a>`:''}
   ${manage&&canEdit(m)?`<div class="d-flex gap-2 mt-auto pt-3"><button class="btn btn-sm btn-soft" data-e="${m.id}">Ubah</button><button class="btn btn-sm btn-soft-danger" data-d="${m.id}">Hapus</button></div>`:''}
  </div></div></div>`).join('')+'</div>';
}
function filters(list){
  const subs=['Semua',...new Set(list.map(m=>m.mapel).filter(Boolean))];
  if(!subs.includes(mapel))mapel='Semua';
  return `<div class="d-flex flex-wrap gap-2 align-items-center mb-3"><input id="q" class="form-control" style="max-width:260px" placeholder="Cari judul materi" value="${esc(q)}">${subs.map(s=>`<button class="btn btn-sm rounded-pill ${s===mapel?'btn-primary':'btn-outline-secondary'}" data-f="${esc(s)}">${esc(s)}</button>`).join('')}</div>`;
}
const flt=l=>l.filter(m=>(mapel==='Semua'||m.mapel===mapel)&&(!q||(m.judul||'').toLowerCase().includes(q.toLowerCase())));
function studentHome(){return title('Halo, '+esc(cur.nama.split(' ')[0]))+filters(mats)+cards(flt(mats),false)}
function teacherHome(){
  const mine=mats.filter(m=>m.authorEmail===cur.email);
  return `<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><h2 class="h3 fw-bold m-0">Beranda guru</h2><button class="btn btn-primary" data-t="tambah">+ Tambah materi</button></div>
   <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card"><div class="card-body"><div class="fs-2 fw-bold text-primary">${mine.length}</div><div class="text-body-secondary">materi saya</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card"><div class="card-body"><div class="fs-2 fw-bold text-primary">${new Set(mine.map(m=>m.mapel)).size}</div><div class="text-body-secondary">mata pelajaran</div></div></div></div></div>`+
  (mine.length?filters(mine)+cards(flt(mine),true):empty('Anda belum menambahkan materi. Mulai dengan “Tambah materi”.'));
}
function listView(list,t,manage){return title(t)+filters(list)+cards(flt(list),manage)}
function formView(){
  const f=form||{};
  return title(f.id?'Ubah materi':'Tambah materi')+`<form id="mf" class="card card-body vstack gap-3">
   <div><label class="form-label">Judul</label><input class="form-control" name="judul" required value="${esc(f.judul)}"></div>
   <div class="row g-3"><div class="col-sm-6"><label class="form-label">Mata pelajaran</label><input class="form-control" name="mapel" required value="${esc(f.mapel)}" placeholder="Contoh: Matematika"></div>
   <div class="col-sm-6"><label class="form-label">Kelas</label><input class="form-control" name="kelas" required value="${esc(f.kelas)}" placeholder="Contoh: 8A"></div></div>
   <div><label class="form-label">Isi materi</label><textarea class="form-control" name="isi" rows="7">${esc(f.isi)}</textarea></div>
   <div><label class="form-label">Tautan (opsional)</label><input class="form-control" name="link" type="url" value="${esc(f.link)}" placeholder="https://"></div>
   <div class="d-flex gap-2"><button class="btn btn-primary fw-semibold" type="submit">Simpan materi</button>${f.id?'<button class="btn btn-outline-secondary" type="button" id="cx">Batal</button>':''}</div></form>`;
}
function usersView(){
  const rows=Object.keys(accts).map(id=>{const u=accts[id];return `<div class="list-group-item d-flex flex-wrap gap-2 justify-content-between align-items-center">
   <div><b>${esc(u.nama)}</b><div class="small text-body-secondary">${esc(id)}</div></div>
   <div class="d-flex gap-2"><select class="form-select form-select-sm w-auto" data-r="${esc(id)}"><option value="siswa"${u.role==='siswa'?' selected':''}>Siswa</option><option value="guru"${u.role==='guru'?' selected':''}>Guru</option></select>
   <button class="btn btn-outline-danger btn-sm" data-x="${esc(id)}">Hapus akun</button></div></div>`}).join('');
  return title('Pengguna')+(rows?`<div class="list-group">${rows}</div>`:empty('Belum ada yang mendaftar.'));
}

document.addEventListener('click',async e=>{
  const t=e.target.closest('button');if(!t)return;const g=k=>t.dataset[k];
  try{
    if(t.id==='out'){cur=null;save('');authTab='login';tab='home';render()}
    else if(g('ka')){await kuisAct(g('ka'),g('kv'))}
    else if(g('a')){authTab=g('a');msg='';render()}
    else if(g('t')){tab=g('t');if(tab!=='tambah')form=null;kForm=taking=result=hasilFor=null;render()}
    else if(g('f')!==undefined){mapel=g('f');render()}
    else if(g('e')){form=mats.find(m=>m.id===g('e'));tab='tambah';render();scrollTo(0,0)}
    else if(g('d')){const m=mats.find(x=>x.id===g('d'));if(confirm('Hapus materi “'+m.judul+'”?'))await db.doc('materi/'+m.id).delete()}
    else if(g('x')){if(confirm('Hapus akun ini?'))await db.doc('accounts/'+g('x')).delete()}
    else if(t.id==='cx'){form=null;tab='home';render()}
  }catch(err){alert('Gagal: '+(err.message||err.code||'coba lagi'))}
});
document.addEventListener('input',e=>{if(e.target.id==='q'){q=e.target.value;const p=e.target.selectionStart;render();const n=$('#q');n.focus();n.setSelectionRange(p,p)}});
document.addEventListener('change',async e=>{
  const s=e.target.closest('select[data-r]');
  if(s)try{await db.doc('accounts/'+s.dataset.r).update({role:s.value})}catch(err){alert('Gagal mengubah peran')}
});
document.addEventListener('submit',async e=>{
  e.preventDefault();
  try{
    if(e.target.id==='af'){
      const d=Object.fromEntries(new FormData(e.target));const em=d.email.trim().toLowerCase();const h=await hash(em,d.pw);
      if(authTab==='register'){
        if(em===ADMIN.email||accts[em]){msg='Email ini sudah terdaftar.';return render()}
        await db.doc('accounts/'+em).set({nama:d.nama.trim(),role:d.role==='guru'?'guru':'siswa',hash:h,createdAt:Date.now()});
        cur={nama:d.nama.trim(),role:d.role==='guru'?'guru':'siswa',email:em};
      }else{
        const u=em===ADMIN.email?ADMIN:accts[em];
        if(!u||u.hash!==h){msg='Email atau kata sandi salah.';return render()}
        cur={...u,email:em};
      }
      save(em);msg='';tab='home';render();
    }else if(e.target.id==='mf'){
      const d=Object.fromEntries(new FormData(e.target));
      if(form&&form.id)await db.doc('materi/'+form.id).update(d);
      else await db.collection('materi').add({...d,authorEmail:cur.email,authorName:cur.nama,createdAt:Date.now()});
      form=null;tab='home';render();
    }
  }catch(err){alert('Gagal: '+(err.message||err.code||'coba lagi'))}
});

// ===== Soal & kuis (pilihan ganda A-D) =====
const blankQ=()=>({q:'',o:['','','',''],a:0});
const pct=h=>Math.round(h.skor/h.total*100);
const best=k=>{const r=hs.filter(h=>h.kuisId===k.id&&h.siswaEmail===cur.email);return r.length?Math.max(...r.map(pct)):null};

function kuisView(){
  if(kForm)return builderView();
  if(taking)return takeView();
  if(result)return resultView();
  if(hasilFor)return hasilView();
  return cur.role==='siswa'?kuisSiswa():kuisGuru();
}
function kuisSiswa(){
  return title('Kuis')+(qz.length?'<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">'+qz.map(k=>{const b=best(k);return `<div class="col"><div class="card h-100"><div class="card-body d-flex flex-column">
   <span class="mapel align-self-start" style="--h:${hue(k.mapel)}">${esc(k.mapel)}</span>
   <h3 class="card-title mt-3">${esc(k.judul)}</h3>
   <div class="meta mb-3"><span class="fw-semibold">Kelas ${esc(k.kelas)} · ${k.qs.length} soal</span><span class="text-body-secondary"> · oleh ${esc(k.authorName)}</span></div>
   ${b!==null?`<div class="mb-2">Nilai terbaik: <b class="text-primary">${b}</b></div>`:''}
   <button class="btn btn-primary mt-auto" data-ka="take" data-kv="${k.id}">${b!==null?'Kerjakan lagi':'Mulai kuis'}</button>
  </div></div></div>`}).join('')+'</div>':empty('Belum ada kuis dari guru.'));
}
function kuisGuru(){
  const list=cur.role==='admin'?qz:qz.filter(k=>k.authorEmail===cur.email);
  const head=`<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><h2 class="h3 fw-bold m-0">Soal &amp; kuis</h2>${cur.role==='guru'?'<button class="btn btn-primary" data-ka="new">+ Buat kuis</button>':''}</div>`;
  return head+(list.length?'<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3">'+list.map(k=>{
    const r=hs.filter(h=>h.kuisId===k.id),avg=r.length?Math.round(r.reduce((s,h)=>s+pct(h),0)/r.length):'-';
    return `<div class="col"><div class="card h-100"><div class="card-body d-flex flex-column">
     <span class="mapel align-self-start" style="--h:${hue(k.mapel)}">${esc(k.mapel)}</span>
     <h3 class="card-title mt-3">${esc(k.judul)}</h3>
     <div class="meta mb-3"><span class="fw-semibold">Kelas ${esc(k.kelas)} · ${k.qs.length} soal</span><span class="text-body-secondary"> · oleh ${esc(k.authorName)}</span></div>
     <div class="mb-2 small text-body-secondary">${r.length} pengerjaan · rata-rata <b class="text-primary">${avg}</b></div>
     <div class="d-flex gap-2 mt-auto pt-2"><button class="btn btn-sm btn-soft" data-ka="hasil" data-kv="${k.id}">Lihat hasil</button><button class="btn btn-sm btn-soft-danger" data-ka="delk" data-kv="${k.id}">Hapus</button></div>
    </div></div></div>`}).join('')+'</div>':empty('Belum ada kuis. Mulai dengan “Buat kuis”.'));
}
function builderView(){
  const k=kForm;
  return title('Buat kuis')+`<form id="kb" class="vstack gap-3">
   <div class="card card-body vstack gap-3">
    <div><label class="form-label">Judul kuis</label><input class="form-control" data-kf="judul" required value="${esc(k.judul)}"></div>
    <div class="row g-3"><div class="col-sm-6"><label class="form-label">Mata pelajaran</label><input class="form-control" data-kf="mapel" required value="${esc(k.mapel)}" placeholder="Contoh: Matematika"></div>
    <div class="col-sm-6"><label class="form-label">Kelas</label><input class="form-control" data-kf="kelas" required value="${esc(k.kelas)}" placeholder="Contoh: 8A"></div></div>
   </div>
   ${k.qs.map((x,i)=>`<div class="card card-body vstack gap-2">
    <div class="d-flex justify-content-between align-items-center"><b>Soal ${i+1}</b>${k.qs.length>1?`<button type="button" class="btn btn-sm btn-soft-danger" data-ka="delq" data-kv="${i}">Hapus soal</button>`:''}</div>
    <textarea class="form-control" rows="2" data-qf="${i}" required placeholder="Tulis pertanyaan">${esc(x.q)}</textarea>
    ${x.o.map((o,j)=>`<div class="input-group"><div class="input-group-text"><input class="form-check-input mt-0" type="radio" name="a${i}" data-af="${i}" value="${j}"${x.a===j?' checked':''} aria-label="Jawaban benar"></div><span class="input-group-text">${'ABCD'[j]}</span><input class="form-control" data-of="${i}" data-j="${j}" required value="${esc(o)}" placeholder="Pilihan ${'ABCD'[j]}"></div>`).join('')}
    <div class="form-text">Pilih bulatan di sebelah jawaban yang benar.</div></div>`).join('')}
   <div class="d-flex flex-wrap gap-2"><button type="button" class="btn btn-soft" data-ka="addq">+ Tambah soal</button><span class="flex-grow-1"></span>
    <button type="button" class="btn btn-outline-secondary" data-ka="cancel">Batal</button><button class="btn btn-primary" type="submit">Simpan kuis</button></div></form>`;
}
function takeView(){
  const k=taking;
  return title(esc(k.judul))+`<p class="text-body-secondary">${esc(k.mapel)} · Kelas ${esc(k.kelas)} · ${k.qs.length} soal</p>
  <form id="tk" class="vstack gap-3">${k.qs.map((x,i)=>`<div class="card card-body"><div class="fw-semibold mb-2">${i+1}. ${esc(x.q)}</div>${x.o.map((o,j)=>`<div class="form-check"><input class="form-check-input" type="radio" name="s${i}" id="s${i}-${j}" value="${j}" required><label class="form-check-label" for="s${i}-${j}">${'ABCD'[j]}. ${esc(o)}</label></div>`).join('')}</div>`).join('')}
  <div class="d-flex gap-2"><button type="button" class="btn btn-outline-secondary" data-ka="cancel">Batal</button><button class="btn btn-primary" type="submit">Kirim jawaban</button></div></form>`;
}
function resultView(){
  const {k,ans,benar}=result,n=k.qs.length;
  return title('Hasil: '+esc(k.judul))+`<div class="card card-body mb-3"><div class="fs-1 fw-bold text-primary">${Math.round(benar/n*100)}</div><div class="text-body-secondary">${benar} dari ${n} soal benar</div></div>`+
  k.qs.map((x,i)=>`<div class="card card-body mb-2"><div class="fw-semibold mb-1">${i+1}. ${esc(x.q)}</div>
   <div class="${ans[i]===x.a?'text-success':'text-danger'}">Jawabanmu: ${'ABCD'[ans[i]]}. ${esc(x.o[ans[i]])}</div>
   ${ans[i]===x.a?'':`<div class="text-success">Jawaban benar: ${'ABCD'[x.a]}. ${esc(x.o[x.a])}</div>`}</div>`).join('')+
  '<button class="btn btn-primary mt-2" data-ka="cancel">Kembali ke daftar kuis</button>';
}
function hasilView(){
  const k=qz.find(x=>x.id===hasilFor);if(!k){hasilFor=null;return kuisGuru()}
  const r=hs.filter(h=>h.kuisId===k.id).sort((a,b)=>b.createdAt-a.createdAt);
  return title('Hasil: '+esc(k.judul))+(r.length?`<div class="card"><div class="list-group list-group-flush">${r.map(h=>`<div class="list-group-item d-flex justify-content-between align-items-center"><span><b>${esc(h.siswaNama)}</b><span class="text-body-secondary small"> · ${new Date(h.createdAt).toLocaleString('id-ID')}</span></span><b class="text-primary">${pct(h)}</b></div>`).join('')}</div></div>`:empty('Belum ada siswa yang mengerjakan.'))+'<button class="btn btn-outline-secondary mt-3" data-ka="cancel">Kembali</button>';
}
async function kuisAct(a,v){
  if(a==='new')kForm={judul:'',mapel:'',kelas:'',qs:[blankQ()]};
  else if(a==='addq')kForm.qs.push(blankQ());
  else if(a==='delq')kForm.qs.splice(+v,1);
  else if(a==='take')taking=qz.find(k=>k.id===v);
  else if(a==='hasil')hasilFor=v;
  else if(a==='delk'){if(!confirm('Hapus kuis ini beserta hasilnya?'))return;await db.doc('kuis/'+v).delete();for(const h of hs.filter(h=>h.kuisId===v))await db.doc('hasil/'+h.id).delete()}
  else if(a==='cancel')kForm=taking=result=hasilFor=null;
  render();
}
// Isian builder disimpan ke draft tanpa render ulang, supaya kursor tidak hilang
document.addEventListener('input',e=>{
  const d=e.target.dataset;if(!kForm)return;
  if(d.kf)kForm[d.kf]=e.target.value;
  else if(d.qf!==undefined)kForm.qs[d.qf].q=e.target.value;
  else if(d.of!==undefined)kForm.qs[d.of].o[d.j]=e.target.value;
});
document.addEventListener('change',e=>{if(kForm&&e.target.dataset.af!==undefined)kForm.qs[e.target.dataset.af].a=+e.target.value});
document.addEventListener('submit',async e=>{
  try{
    if(e.target.id==='kb'){
      const k=kForm;
      await db.collection('kuis').add({judul:k.judul.trim(),mapel:k.mapel.trim(),kelas:k.kelas.trim(),qs:k.qs.map(x=>({q:x.q.trim(),o:x.o.map(o=>o.trim()),a:x.a})),authorEmail:cur.email,authorName:cur.nama,createdAt:Date.now()});
      kForm=null;render();
    }else if(e.target.id==='tk'){
      const fd=new FormData(e.target),k=taking,ans=k.qs.map((x,i)=>+fd.get('s'+i)),benar=ans.filter((a,i)=>a===k.qs[i].a).length;
      await db.collection('hasil').add({kuisId:k.id,siswaEmail:cur.email,siswaNama:cur.nama,skor:benar,total:k.qs.length,createdAt:Date.now()});
      result={k,ans,benar};taking=null;render();
    }
  }catch(err){alert('Gagal: '+(err.message||err.code||'coba lagi'))}
});

// Tema terang/gelap: Bootstrap 5.3 membaca atribut data-bs-theme di <html>
const root=document.documentElement;
const isDark=()=>root.getAttribute('data-bs-theme')==='dark';
function paintTheme(){$('#theme').textContent=isDark()?'☀️ Terang':'🌙 Gelap'}
$('#theme').addEventListener('click',()=>{
  const n=isDark()?'light':'dark';
  root.setAttribute('data-bs-theme',n);
  try{localStorage.setItem('rm-theme',n)}catch(e){}
  paintTheme();
});
paintTheme();
init();render();