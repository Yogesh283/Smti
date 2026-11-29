<script>
    (function () {
        if (window.self !== window.top) return;
        var here = @json(request()->path());
        var search = window.location.search || "";
        var toWeb = {
            "app": @json(url('/')),
            "app/home": @json(url('/')),
            "app/membership": @json(url('/membership')),
            "app/projects": @json(url('/projects')),
            "app/donate": @json(url('/donate')),
            "app/purpose": @json(url('/donate')),
            "app/payment": @json(url('/payment')),
            "app/receipt": @json(url('/receipt')),
            "app/dashboard": @json(url('/'))
        };
        var target = toWeb[here];
        if (!target) return;
        document.documentElement.classList.add("go-app");
        if (/donate|payment|receipt|purpose/.test(here)) target += search;
        window.location.replace(target);
    })();
</script>
<style>html.go-app body { visibility: hidden; }</style>
