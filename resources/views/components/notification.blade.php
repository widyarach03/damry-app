<style>
#damry-dialog { border:0; border-radius:18px; padding:26px; width:min(420px, calc(100% - 32px)); max-height:90vh; overflow:auto; margin:auto; background:#24100f; color:white; font-family:Poppins, sans-serif; box-shadow:0 16px 60px #0005; text-align:center; box-sizing:border-box; }
#damry-dialog::backdrop { background:rgba(0,0,0,.55); }
#damry-dialog .dn-icon { width:58px; height:58px; margin:0 auto 14px; border-radius:50%; background:#50302e; color:#ff6875; display:grid; place-items:center; font-size:30px; font-weight:600; }
#damry-dialog[data-type="success"] .dn-icon { color:#86efac; }
#damry-dialog h2 { font-size:21px; line-height:1.4; margin:0 0 10px; color:white; }
#damry-dialog p { font-size:14px; line-height:1.7; color:#e5d5d5; margin:0 0 22px; white-space:pre-wrap; overflow-wrap:anywhere; }
#damry-dialog .dn-actions { display:flex; gap:10px; justify-content:center; }
#damry-dialog button { flex:1; border:0; border-radius:10px; padding:11px 15px; font:500 14px Poppins,sans-serif; color:white; cursor:pointer; }
#damry-dialog button:focus-visible { outline:2px solid white; outline-offset:3px; }
#damry-dialog .dn-cancel { background:#50302e; }
#damry-dialog .dn-ok { background:#ed071b; }
#damry-dialog .dn-ok:hover { background:#c90012; }
#damry-dialog button[hidden] { display:none; }
</style>
<dialog id="damry-dialog" aria-labelledby="dn-title" aria-describedby="dn-message">
    <div class="dn-icon" id="dn-icon" aria-hidden="true">?</div>
    <h2 id="dn-title"></h2>
    <p id="dn-message"></p>
    <div class="dn-actions">
        <button type="button" class="dn-cancel" id="dn-cancel">Batal</button>
        <button type="button" class="dn-ok" id="dn-ok">OK</button>
    </div>
</dialog>
<script>
(() => {
    const dialog = document.getElementById('damry-dialog');
    const cancel = document.getElementById('dn-cancel');
    const ok = document.getElementById('dn-ok');
    let resolveCurrent = null;
    let previousFocus = null;
    function finish(result) {
        if (!resolveCurrent) return;
        const resolve = resolveCurrent;
        resolveCurrent = null;
        dialog.close();
        previousFocus?.focus();
        resolve(result);
    }
    cancel.addEventListener('click', () => finish(false));
    ok.addEventListener('click', () => finish(true));
    dialog.addEventListener('cancel', event => { event.preventDefault(); finish(false); });
    function show(options = {}) {
        if (resolveCurrent) return Promise.resolve(false);
        const type = options.type || 'info';
        const confirmation = type === 'confirm';
        dialog.dataset.type = type;
        document.getElementById('dn-icon').textContent = ({confirm:'?', success:'✓', error:'!', warning:'!', info:'i'})[type] || 'i';
        document.getElementById('dn-title').textContent = options.title || ({confirm:'Konfirmasi',success:'Berhasil',error:'Terjadi Kesalahan',warning:'Perhatian',info:'Informasi'})[type] || 'Informasi';
        document.getElementById('dn-message').textContent = options.message || '';
        cancel.hidden = !confirmation;
        cancel.textContent = options.cancelText || 'Batal';
        ok.textContent = options.confirmText || (confirmation ? 'Ya, Lanjutkan' : 'OK');
        previousFocus = document.activeElement;
        return new Promise(resolve => {
            resolveCurrent = resolve;
            dialog.showModal();
            (confirmation ? cancel : ok).focus();
        });
    }
    window.DAMRY = {
        confirm: options => show({...options, type:'confirm'}),
        notify: options => show(options)
    };
})();
</script>