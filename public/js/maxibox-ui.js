(function () {
    "use strict";

    var sidebar = document.querySelector(".sidebar");

    function setNav(open) {
        if (!sidebar) return;
        sidebar.classList.toggle("open", open);
        document.body.classList.toggle("nav-open", open);
    }

    document.querySelectorAll("[data-mx-nav-toggle]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            setNav(!(sidebar && sidebar.classList.contains("open")));
        });
    });

    var backdrop = document.getElementById("mxBackdrop");
    if (backdrop)
        backdrop.addEventListener("click", function () {
            setNav(false);
        });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") setNav(false);
    });

    if (sidebar) {
        sidebar.addEventListener("click", function (e) {
            if (e.target.closest("a")) setNav(false);
        });
    }

    window.addEventListener("resize", function () {
        if (window.innerWidth >= 992) setNav(false);
    });

    var SUBMIT_SEL =
        'button[type="submit"], button:not([type]), input[type="submit"]';

    document.addEventListener("submit", function (e) {
        var form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (form.hasAttribute("data-no-lock")) return;
        if ((form.getAttribute("method") || "get").toLowerCase() === "get")
            return;

        var submitter = e.submitter;

        setTimeout(function () {
            if (e.defaultPrevented) return;
            form.querySelectorAll(SUBMIT_SEL).forEach(function (b) {
                if (b.tagName === "BUTTON" && (b === submitter || !submitter)) {
                    b.dataset.mxHtml = b.innerHTML;
                    b.innerHTML =
                        '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>' +
                        (b.dataset.loadingText || "Memproses...");
                    b.classList.add("is-loading");
                }
                b.disabled = true;
            });
        }, 0);
    });

    window.addEventListener("pageshow", function (ev) {
        if (!ev.persisted) return;
        document.querySelectorAll("[data-mx-html]").forEach(function (b) {
            b.innerHTML = b.dataset.mxHtml;
            b.classList.remove("is-loading");
            delete b.dataset.mxHtml;
        });
        document.querySelectorAll(SUBMIT_SEL).forEach(function (b) {
            b.disabled = false;
        });
    });
})();
