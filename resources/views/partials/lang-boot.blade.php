<script>
    try {
        var savedLang = localStorage.getItem("samaj-lang");
        if (savedLang === "en" || savedLang === "hi") {
            document.documentElement.lang = savedLang;
        }
    } catch (e) {}
</script>
