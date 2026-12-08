(function (global) {
    const KUNCI_TOKEN = 'sifkp_token';
    function token() { return sessionStorage.getItem(KUNCI_TOKEN); }
    function decodeToken(value) {
        try {
            const bagian = value.split('.')[1].replace(/-/g, '+').replace(/_/g, '/');
            return JSON.parse(decodeURIComponent(Array.prototype.map.call(atob(bagian), c => '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2)).join('')));
        } catch (_) { return null; }
    }
    global.Auth = {
        ambilToken: token,
        simpanToken: value => sessionStorage.setItem(KUNCI_TOKEN, value.trim()),
        hapusToken: () => sessionStorage.removeItem(KUNCI_TOKEN),
        ambilKlaim: () => token() ? decodeToken(token()) : null,
        ambilPeran: () => { const klaim = token() ? decodeToken(token()) : null; return klaim && klaim.role; },
        logout: () => { sessionStorage.removeItem(KUNCI_TOKEN); global.location.href = '/web/token.html'; }
    };
})(window);
