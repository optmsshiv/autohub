// API CLIENT — ../ paths for root folder. Pages are in /pages/, API is in /api/
const API_BASE = '../api/v1';
const API = {
  token: () => localStorage.getItem('autohub_token'),
  headers(){ return {'Content-Type':'application/json','Authorization':'Bearer '+this.token()} },
  async req(path, opts={}){
    let [file, query] = path.split('?');
    if(!file.endsWith('.php')) file += '.php';
    const url = API_BASE + '/' + file + (query ? '?' + query : '');
    const r = await fetch(url, {...opts, headers: this.headers()});
    const j = await r.json().catch(()=>({success:false,error:{message:'Invalid JSON from server'}}));
    if(r.status===401){ localStorage.removeItem('autohub_token'); if(!location.pathname.includes('login')) location.href='login'; throw new Error('Session expired'); }
    if(!j.success) throw new Error(j.error?.message || 'API error');
    return j.data;
  },
  get(p){ return this.req(p) },
  post(p,b){ return this.req(p,{method:'POST',body:JSON.stringify(b)}) },
  put(p,b){ return this.req(p,{method:'PUT',body:JSON.stringify(b)}) },
};
function currentUser(){ try{ return JSON.parse(localStorage.getItem('autohub_user')||'{}') }catch(e){ return {} } }
function requireAuth(){
  if(!API.token()){ location.href='login'; return false }
  const u=currentUser();
  const n=document.getElementById('userName'); if(n) n.textContent=u.name||'User';
  const r=document.getElementById('userRole'); if(r) r.textContent=(u.role||'')+' • '+(u.tenant_name||u.tenant_id||'');
  return true;
}
function logout(){ localStorage.removeItem('autohub_token'); localStorage.removeItem('autohub_user'); location.href='login'; }