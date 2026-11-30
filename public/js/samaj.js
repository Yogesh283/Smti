(function () {
    var refreshDynamic = function () {};

    /* —— Global toast + page loader —— */
    var toastRoot = document.getElementById("samaj-toast-root");
    var pageLoader = document.getElementById("samaj-page-loader");
    var loaderTimer = null;

    function uiLangIsEn() {
        return document.documentElement.lang === "en";
    }

    function showToast(type, message, title) {
        if (!toastRoot || !message) {
            return;
        }
        var kind = type === "success" ? "success" : "error";
        var el = document.createElement("div");
        el.className = "samaj-toast is-" + kind;
        el.setAttribute("role", kind === "error" ? "alert" : "status");

        var titleEl = document.createElement("p");
        titleEl.className = "samaj-toast-title";
        titleEl.textContent = title || (kind === "success"
            ? (uiLangIsEn() ? "Success" : "सफल")
            : (uiLangIsEn() ? "Error" : "त्रुटि"));

        var msgEl = document.createElement("p");
        msgEl.className = "samaj-toast-msg";
        msgEl.textContent = String(message);

        var closeBtn = document.createElement("button");
        closeBtn.type = "button";
        closeBtn.className = "samaj-toast-close";
        closeBtn.setAttribute("aria-label", "Close");
        closeBtn.innerHTML = "&times;";
        closeBtn.addEventListener("click", function () {
            el.remove();
        });

        el.appendChild(titleEl);
        el.appendChild(closeBtn);
        el.appendChild(msgEl);
        toastRoot.appendChild(el);

        window.setTimeout(function () {
            if (el.parentNode) {
                el.remove();
            }
        }, kind === "error" ? 7000 : 4200);
    }

    function showPageLoader() {
        if (!pageLoader) {
            return;
        }
        pageLoader.hidden = false;
        pageLoader.setAttribute("aria-hidden", "false");
        document.documentElement.classList.add("is-page-loading");
    }

    function hidePageLoader() {
        if (!pageLoader) {
            return;
        }
        pageLoader.hidden = true;
        pageLoader.setAttribute("aria-hidden", "true");
        document.documentElement.classList.remove("is-page-loading");
        if (loaderTimer) {
            window.clearTimeout(loaderTimer);
            loaderTimer = null;
        }
    }

    window.samajUi = {
        success: function (message, title) { showToast("success", message, title); },
        error: function (message, title) { showToast("error", message, title); },
        toast: showToast,
        showLoader: showPageLoader,
        hideLoader: hidePageLoader
    };

    // Replace native alerts with popup
    window.alert = function (message) {
        showToast("error", message, uiLangIsEn() ? "Notice" : "सूचना");
    };

    // Session flash toasts
    if (Array.isArray(window.samajFlashToasts)) {
        window.samajFlashToasts.forEach(function (item) {
            if (!item) return;
            var text = uiLangIsEn() ? (item.en || item.hi) : (item.hi || item.en);
            showToast(item.type === "success" ? "success" : "error", text);
        });
    }

    // Round loader on page navigation
    document.addEventListener("click", function (event) {
        var link = event.target.closest("a[href]");
        if (!link) return;
        if (event.defaultPrevented) return;
        if (event.button !== 0) return;
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (link.target && link.target !== "_self") return;
        if (link.hasAttribute("download")) return;
        if (link.getAttribute("href").indexOf("#") === 0) return;

        var href = link.href;
        if (!href) return;
        try {
            var url = new URL(href, window.location.href);
            if (url.origin !== window.location.origin) return;
            if (url.href.split("#")[0] === window.location.href.split("#")[0]) return;
        } catch (e) {
            return;
        }

        showPageLoader();
        loaderTimer = window.setTimeout(hidePageLoader, 12000);
    }, true);

    document.addEventListener("submit", function (event) {
        var form = event.target;
        if (!form || form.tagName !== "FORM") return;
        if (form.hasAttribute("data-no-loader")) return;
        if (event.defaultPrevented) return;
        showPageLoader();
        loaderTimer = window.setTimeout(hidePageLoader, 12000);
    }, true);

    window.addEventListener("pageshow", hidePageLoader);
    window.addEventListener("pagehide", hidePageLoader);
    document.addEventListener("DOMContentLoaded", hidePageLoader);

    function applyLang(lang) {
        lang = lang === "en" ? "en" : "hi";
        document.documentElement.lang = lang;
        try { localStorage.setItem("samaj-lang", lang); } catch (e) {}
        document.querySelectorAll("[data-lang]").forEach(function (button) {
            button.classList.toggle("is-selected", button.getAttribute("data-lang") === lang);
            button.setAttribute("aria-pressed", button.getAttribute("data-lang") === lang ? "true" : "false");
        });
        document.querySelectorAll("[data-ph-en]").forEach(function (field) {
            field.placeholder = lang === "en" ? field.getAttribute("data-ph-en") : field.getAttribute("data-ph-hi");
        });
        document.querySelectorAll("[data-aria-en]").forEach(function (field) {
            field.setAttribute("aria-label", lang === "en" ? field.getAttribute("data-aria-en") : field.getAttribute("data-aria-hi"));
        });
        refreshDynamic();
    }

    document.querySelectorAll("[data-lang]").forEach(function (button) {
        button.addEventListener("click", function () {
            applyLang(button.getAttribute("data-lang"));
        });
    });

    var saved = "hi";
    try { saved = localStorage.getItem("samaj-lang") || "hi"; } catch (e) {}
    applyLang(saved);

    var params = new URLSearchParams(window.location.search);
    function isEn() {
        return document.documentElement.lang === "en";
    }

    var namesHi = {
        yuva: "सामुदायिक युवा सम्मेलन",
        dharamshala: "सामाजिक धर्मशाला",
        vivah: "सामुदायिक विवाह सम्मेलन",
        ann: "दैनिक भंडार (अन्न सेवा)",
        shiksha: "शिक्षा सहायता",
        mahila: "महिला सशक्तिकरण",
        gaushala: "गौशाला एवं पशु सेवा",
        vriddh: "वृद्धाश्रम (वरिष्ठ सेवा)",
        kalyan: "समाज कल्याण एवं राहत कार्य",
        membership: "आजीवन सदस्यता"
    };
    var namesEn = {
        yuva: "Community youth conference",
        dharamshala: "Community dharamshala",
        vivah: "Community marriage conference",
        ann: "Daily kitchen (food service)",
        shiksha: "Education support",
        mahila: "Women’s empowerment",
        gaushala: "Gaushala and animal care",
        vriddh: "Home for elders",
        kalyan: "Welfare and relief",
        membership: "Life membership"
    };
    var methodsHi = {
        upi: "UPI",
        card: "डेबिट / क्रेडिट कार्ड",
        netbanking: "नेट बैंकिंग",
        wallet: "वॉलेट"
    };
    var methodsEn = {
        upi: "UPI",
        card: "Debit / credit card",
        netbanking: "Net banking",
        wallet: "Wallet"
    };

    function projectName(slug) {
        var list = isEn() ? namesEn : namesHi;
        return list[slug] || (isEn() ? "Community service" : "समाज सेवा");
    }

    function methodName(slug) {
        var list = isEn() ? methodsEn : methodsHi;
        return list[slug] || slug || "UPI";
    }

    function memberKey() {
        if (!window.samajUser || !window.samajUser.email) {
            return "";
        }
        return "samaj-member:" + String(window.samajUser.email).toLowerCase();
    }

    function loadMember() {
        var key = memberKey();
        if (!key) {
            return null;
        }
        try {
            var raw = localStorage.getItem(key);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;
        }
    }

    function saveMember(member) {
        var key = memberKey();
        if (!key) {
            return;
        }
        localStorage.setItem(key, JSON.stringify(member));
    }

    if (loadMember()) {
        document.querySelectorAll("[data-membership]").forEach(function (link) {
            link.setAttribute("href", window.samajMemberPage || "/member");
        });
    }

    var photoInput = document.querySelector("[data-photo]");
    var photoPreview = document.querySelector("[data-photo-preview]");
    var photoError = document.querySelector("[data-photo-error]");
    var chosenPhoto = "";

    function fitPhoto(file, done) {
        var reader = new FileReader();
        reader.onload = function () {
            var img = new Image();
            img.onload = function () {
                var size = 360;
                var canvas = document.createElement("canvas");
                canvas.width = size;
                canvas.height = size;
                var ctx = canvas.getContext("2d");
                var scale = Math.max(size / img.width, size / img.height);
                var w = img.width * scale;
                var h = img.height * scale;
                ctx.drawImage(img, (size - w) / 2, (size - h) / 2, w, h);
                done(canvas.toDataURL("image/jpeg", 0.86));
            };
            img.src = reader.result;
        };
        reader.readAsDataURL(file);
    }

    if (photoInput) {
        photoInput.addEventListener("change", function () {
            var file = photoInput.files && photoInput.files[0];
            if (!file) {
                return;
            }
            fitPhoto(file, function (url) {
                chosenPhoto = url;
                if (photoPreview) {
                    photoPreview.src = url;
                    photoPreview.hidden = false;
                }
                if (photoError) {
                    photoError.hidden = true;
                }
            });
        });
    }

    document.querySelectorAll("[data-nav-dd]").forEach(function (dd) {
        var btn = dd.querySelector("[data-nav-dd-btn]");
        var menu = dd.querySelector("[data-nav-dd-menu]");
        if (!btn || !menu) return;
        btn.addEventListener("click", function (e) {
            e.stopPropagation();
            var open = menu.hasAttribute("hidden");
            document.querySelectorAll("[data-nav-dd-menu]").forEach(function (m) { m.setAttribute("hidden", ""); });
            document.querySelectorAll("[data-nav-dd-btn]").forEach(function (b) { b.setAttribute("aria-expanded", "false"); });
            if (open) {
                menu.removeAttribute("hidden");
                btn.setAttribute("aria-expanded", "true");
            }
        });
        menu.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                menu.setAttribute("hidden", "");
                btn.setAttribute("aria-expanded", "false");
                var nav = document.querySelector("[data-nav]");
                if (nav) nav.classList.remove("is-open");
            });
        });
    });
    document.addEventListener("click", function () {
        document.querySelectorAll("[data-nav-dd-menu]").forEach(function (m) { m.setAttribute("hidden", ""); });
        document.querySelectorAll("[data-nav-dd-btn]").forEach(function (b) { b.setAttribute("aria-expanded", "false"); });
    });

    var navToggle = document.querySelector("[data-nav-toggle]");
    var nav = document.querySelector("[data-nav]");
    if (navToggle && nav) {
        navToggle.addEventListener("click", function () {
            var open = nav.classList.toggle("is-open");
            navToggle.setAttribute("aria-expanded", open ? "true" : "false");
        });
    }

    var amountButtons = document.querySelectorAll("[data-amount]");
    var amountInput = document.querySelector("[data-amount-input]");
    var projectCards = document.querySelectorAll("[data-project-card]");
    var projectInput = document.querySelector("[data-project-input]");
    var methodButtons = document.querySelectorAll("[data-method]");
    var payLink = document.querySelector("[data-go]");

    if (amountInput && params.get("amount")) {
        amountInput.value = params.get("amount");
    }

    function selectAmount(value) {
        if (amountInput) {
            amountInput.value = value;
        }
        amountButtons.forEach(function (button) {
            button.classList.toggle("is-selected", button.getAttribute("data-amount") === String(value));
        });
    }

    amountButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            selectAmount(button.getAttribute("data-amount"));
            renderSummary();
        });
    });

    if (amountInput && params.get("amount")) {
        selectAmount(params.get("amount"));
    }

    if (amountInput) {
        amountInput.addEventListener("input", function () {
            amountInput.value = amountInput.value.replace(/[^\d]/g, "").slice(0, 7);
            amountButtons.forEach(function (button) {
                button.classList.remove("is-selected");
            });
            renderSummary();
        });
    }

    function selectProject(slug) {
        projectCards.forEach(function (card) {
            card.classList.toggle("is-selected", card.getAttribute("data-project-card") === slug);
        });
        if (projectInput) {
            projectInput.value = slug;
        }
    }

    projectCards.forEach(function (card) {
        card.addEventListener("click", function () {
            selectProject(card.getAttribute("data-project-card"));
            renderSummary();
        });
    });

    if (params.get("project")) {
        selectProject(params.get("project"));
    }

    methodButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            methodButtons.forEach(function (item) {
                item.classList.remove("is-selected");
            });
            button.classList.add("is-selected");
            renderSummary();
        });
    });

    if (params.get("method")) {
        methodButtons.forEach(function (button) {
            button.classList.toggle("is-selected", button.getAttribute("data-method") === params.get("method"));
        });
    }

    function selection() {
        var amount = amountInput && amountInput.value.trim() ? amountInput.value.trim() : (params.get("amount") || "501");
        var project = projectInput && projectInput.value ? projectInput.value : (params.get("project") || "yuva");
        var methodButton = document.querySelector("[data-method].is-selected");
        var method = methodButton ? methodButton.getAttribute("data-method") : (params.get("method") || "upi");
        var type = params.get("type") || (payLink ? payLink.getAttribute("data-type") : "") || "donation";
        return { amount: amount, project: project, method: method, type: type };
    }

    function renderSummary() {
        var summary = document.querySelector("[data-pay-summary]");
        if (!summary) {
            return;
        }
        var picked = selection();
        var kind = picked.type === "membership" ? (isEn() ? "Membership" : "सदस्यता") : (isEn() ? "Donation" : "दान");
        summary.textContent = kind + " · " + projectName(picked.project) + " · ₹ " + picked.amount + " · " + methodName(picked.method);
    }

    renderSummary();

    function csrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute("content") : "";
    }

    function confirmPayment(picked, afterSave) {
        if (!window.samajUser) {
            var back = window.location.pathname + window.location.search;
            window.location.href = (window.samajLogin || "/login") + "?next=" + encodeURIComponent(back);
            return;
        }
        var utrInput = document.querySelector("[data-utr-input]");
        var utrError = document.querySelector("[data-utr-error]");
        var utr = utrInput ? String(utrInput.value || "").trim().toUpperCase() : (picked.utr || "");
        if (utrInput && (!utr || utr.length < 8)) {
            var utrMsg = isEn()
                ? "Enter the UTR / transaction ID from your UPI app (min 8 characters)."
                : "अपने UPI ऐप से UTR / ट्रांजैक्शन ID लिखें (कम से कम 8 अक्षर)।";
            if (utrError) {
                utrError.hidden = false;
                utrError.textContent = utrMsg;
            }
            if (window.samajUi) window.samajUi.error(utrMsg);
            return;
        }
        if (utrError) utrError.hidden = true;
        if (window.samajUi) window.samajUi.showLoader();

        fetch(window.samajPayConfirm || "/payments/confirm", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken()
            },
            body: JSON.stringify({
                type: picked.type || "donation",
                project: picked.project || "yuva",
                amount: Number(picked.amount || 501),
                method: picked.method || "upi",
                utr: utr
            })
        }).then(function (res) {
            return res.json().then(function (body) {
                return { ok: res.ok, status: res.status, body: body };
            });
        }).then(function (result) {
            if (!result.ok) {
                var msg = isEn()
                    ? "Payment could not be saved. Please try again."
                    : "भुगतान सेव नहीं हो सका। फिर कोशिश करें।";
                if (result.body && result.body.message === "already_member") {
                    msg = isEn() ? "Membership request already exists." : "सदस्यता अनुरोध पहले से है।";
                }
                if (result.body && result.body.errors && result.body.errors.utr) {
                    msg = isEn() ? "This UTR is already used or invalid." : "यह UTR पहले से इस्तेमाल है या गलत है।";
                }
                if (utrError) {
                    utrError.hidden = false;
                    utrError.textContent = msg;
                }
                if (window.samajUi) {
                    window.samajUi.hideLoader();
                    window.samajUi.error(msg);
                }
                return;
            }
            if (window.samajUi) {
                window.samajUi.success(isEn()
                    ? "Payment request saved. Waiting for approval."
                    : "भुगतान अनुरोध सेव हो गया। अप्रूवल का इंतज़ार है।");
            }
            if (typeof afterSave === "function") {
                afterSave(result.body);
            }
            window.location.href = result.body.redirect || "/transactions";
        }).catch(function () {
            if (window.samajUi) {
                window.samajUi.hideLoader();
                window.samajUi.error(isEn() ? "Network error." : "नेटवर्क त्रुटि।");
            } else {
                window.alert(isEn() ? "Network error." : "नेटवर्क त्रुटि।");
            }
        });
    }

    if (payLink) {
        payLink.addEventListener("click", function (event) {
            event.preventDefault();
            var picked = selection();
            var isConfirm = payLink.hasAttribute("data-pay-confirm");

            if (isConfirm) {
                if (!window.samajUser) {
                    var back = window.location.pathname + window.location.search;
                    window.location.href = (window.samajLogin || "/login") + "?next=" + encodeURIComponent(back);
                    return;
                }
                confirmPayment({
                    type: "donation",
                    project: picked.project === "membership" ? "kalyan" : (picked.project || "kalyan"),
                    amount: picked.amount || "501",
                    method: picked.method || "upi"
                });
                return;
            }

            if (!window.samajUser && (picked.type === "donation" || payLink.getAttribute("data-type") === "donation")) {
                var path = "/payment?type=donation&amount=" + encodeURIComponent(picked.amount || "501")
                    + "&project=" + encodeURIComponent(picked.project || "yuva")
                    + "&method=" + encodeURIComponent(picked.method || "upi");
                window.location.href = (window.samajLogin || "/login") + "?next=" + encodeURIComponent(path);
                return;
            }

            var next = new URL(payLink.getAttribute("href") || "/payment", window.location.href);
            if ((payLink.getAttribute("href") || "").indexOf("/payment") === -1 && payLink.getAttribute("data-type") === "donation") {
                next = new URL("/payment", window.location.origin);
            }
            next.searchParams.set("amount", picked.amount || "501");
            next.searchParams.set("project", picked.project || "yuva");
            next.searchParams.set("method", picked.method || "upi");
            next.searchParams.set("type", picked.type || "donation");
            window.location.href = next.pathname + next.search;
        });
    }

    var receipt = document.querySelector("[data-receipt]");

    function fillReceipt() {
        if (!receipt) {
            return;
        }

        function setText(name, value) {
            var node = receipt.querySelector('[data-r="' + name + '"]');
            if (node) {
                node.textContent = value;
            }
        }

        function setPair(name, hiValue, enValue) {
            var hi = receipt.querySelector('[data-r-' + name + '-hi]');
            var en = receipt.querySelector('[data-r-' + name + '-en]');
            if (hi) {
                hi.textContent = hiValue;
            }
            if (en) {
                en.textContent = enValue;
            }
        }

        if (receipt.getAttribute("data-server-receipt") === "1") {
            var type = receipt.getAttribute("data-type") || "donation";
            var amount = receipt.getAttribute("data-amount") || "501";
            var project = receipt.getAttribute("data-project") || "yuva";
            var method = receipt.getAttribute("data-method") || "upi";
            var receiptNo = receipt.getAttribute("data-code") || "—";
            var memberCode = receipt.getAttribute("data-member") || "—";
            var when = receipt.getAttribute("data-date") ? new Date(receipt.getAttribute("data-date")) : new Date();
            var date = when.toLocaleString(isEn() ? "en-IN" : "hi-IN", { day: "2-digit", month: "long", year: "numeric", hour: "2-digit", minute: "2-digit" });
            setText("amount", "₹ " + amount);
            setText("project", projectName(project));
            setText("method", methodName(method));
            setText("date", date);
            setText("receipt", receiptNo);
            setText("member", memberCode);
            setPair("heading", type === "membership" ? "सदस्यता की रसीद" : "दान के लिए धन्यवाद", type === "membership" ? "Membership receipt" : "Thank you for the donation");
            return;
        }

        var typeQ = params.get("type") || "donation";
        var amountQ = params.get("amount") || "501";
        var projectQ = params.get("project") || "kalyan";
        if (projectQ === "membership") {
            projectQ = "kalyan";
        }
        if (typeQ === "membership") {
            typeQ = "donation";
        }
        var methodQ = params.get("method") || "upi";
        var dateQ = new Date().toLocaleDateString(isEn() ? "en-IN" : "hi-IN", { day: "2-digit", month: "long", year: "numeric" });
        setText("amount", "₹ " + amountQ);
        setText("project", projectName(projectQ));
        setText("method", methodName(methodQ));
        setText("date", dateQ);
        setText("receipt", "—");
        setText("member", "—");
        setPair("heading", typeQ === "membership" ? "सदस्यता की रसीद" : "दान के लिए धन्यवाद", typeQ === "membership" ? "Membership receipt" : "Thank you for the donation");
        setPair("note", "रसीद डेटाबेस से लोड नहीं हुई। लॉगिन कर दान दोबारा करें।", "Receipt was not loaded from the database. Sign in and donate again.");
    }

    fillReceipt();
    refreshDynamic = function () {
        renderSummary();
        fillReceipt();
    };

    var memberRoot = document.querySelector("[data-member-root]");
    if (memberRoot) {
        var cardMember = memberRoot.getAttribute("data-server-card") === "1" ? {
            name: memberRoot.getAttribute("data-name"),
            mobile: memberRoot.getAttribute("data-mobile") || "",
            memberId: memberRoot.getAttribute("data-code"),
            rankHi: memberRoot.getAttribute("data-rank-hi") || "सदस्य",
            rankEn: memberRoot.getAttribute("data-rank-en") || "Member",
            photo: memberRoot.getAttribute("data-photo"),
            paidAt: memberRoot.getAttribute("data-date"),
            amount: "100",
            method: "upi",
            receiptNo: memberRoot.getAttribute("data-code")
        } : loadMember();
        var empty = memberRoot.querySelector("[data-member-empty]");
        var ready = memberRoot.querySelector("[data-member-ready]");
        if (!cardMember) {
            if (empty) {
                empty.hidden = false;
            }
        } else if (ready) {
            ready.hidden = false;
            var when = new Date(cardMember.paidAt);
            var dateText = when.toLocaleDateString(isEn() ? "en-IN" : "hi-IN", { day: "2-digit", month: "long", year: "numeric" });
            memberRoot.querySelector("[data-card-photo]").src = cardMember.photo;
            memberRoot.querySelectorAll("[data-card-name], [data-card-name-2]").forEach(function (node) {
                node.textContent = cardMember.name;
            });
            var rankHi = memberRoot.querySelector("[data-card-rank-hi]");
            var rankEn = memberRoot.querySelector("[data-card-rank-en]");
            if (rankHi) rankHi.textContent = cardMember.rankHi || "सदस्य";
            if (rankEn) rankEn.textContent = cardMember.rankEn || "Member";
            memberRoot.querySelectorAll("[data-card-date]").forEach(function (node) {
                node.textContent = dateText;
            });
            memberRoot.querySelectorAll("[data-card-id], [data-card-id-2]").forEach(function (node) {
                node.textContent = cardMember.memberId;
            });
            memberRoot.querySelectorAll("[data-card-mobile-plain], [data-card-mobile-plain-2]").forEach(function (node) {
                node.textContent = cardMember.mobile || "—";
            });
            var oldMobile = memberRoot.querySelector("[data-card-mobile]");
            if (oldMobile) {
                oldMobile.textContent = cardMember.mobile ? (isEn() ? "Mobile " : "मोबाइल ") + cardMember.mobile : "";
            }
            function setM(name, value) {
                var node = memberRoot.querySelector('[data-m="' + name + '"]');
                if (node) {
                    node.textContent = value;
                }
            }
            setM("name", cardMember.name);
            setM("member", cardMember.memberId);
            setM("mobile", cardMember.mobile || "—");
            setM("amount", "₹ " + cardMember.amount);
            setM("method", methodName(cardMember.method));
            setM("date", dateText);
            setM("receipt", cardMember.receiptNo);

            function roundRect(ctx, x, y, w, h, r) {
                ctx.beginPath();
                ctx.moveTo(x + r, y);
                ctx.arcTo(x + w, y, x + w, y + h, r);
                ctx.arcTo(x + w, y + h, x, y + h, r);
                ctx.arcTo(x, y + h, x, y, r);
                ctx.arcTo(x, y, x + w, y, r);
                ctx.closePath();
            }

            function withPhoto(done) {
                var img = new Image();
                img.onload = function () { done(img); };
                img.src = cardMember.photo;
            }

            function paintCard(done) {
                withPhoto(function (img) {
                    var canvas = document.createElement("canvas");
                    canvas.width = 1000;
                    canvas.height = 640;
                    var ctx = canvas.getContext("2d");
                    ctx.fillStyle = "#2a1406";
                    ctx.fillRect(0, 0, 1000, 640);
                    ctx.strokeStyle = "#d4a017";
                    ctx.lineWidth = 10;
                    ctx.strokeRect(18, 18, 964, 604);
                    ctx.fillStyle = "#4a250c";
                    ctx.fillRect(36, 36, 928, 568);
                    ctx.fillStyle = "#fffdf6";
                    roundRect(ctx, 56, 70, 210, 260, 16);
                    ctx.fill();
                    ctx.save();
                    roundRect(ctx, 56, 70, 210, 260, 16);
                    ctx.clip();
                    ctx.drawImage(img, 56, 70, 210, 260);
                    ctx.restore();
                    ctx.strokeStyle = "#f0c35a";
                    ctx.lineWidth = 4;
                    roundRect(ctx, 56, 70, 210, 260, 16);
                    ctx.stroke();
                    ctx.fillStyle = "#ffe08a";
                    ctx.font = "800 30px 'Noto Sans Devanagari', sans-serif";
                    ctx.fillText(isEn() ? "Shri Ram Phoolmali Samaj Kalyan Samiti" : "श्रीराम फुलमाली समाज कल्याण समिति", 290, 100);
                    ctx.fillStyle = "#ffffff";
                    ctx.font = "700 26px 'Noto Sans Devanagari', sans-serif";
                    ctx.fillText(isEn() ? "Member identity card" : "सदस्य पहचान पत्र", 290, 145);
                    ctx.fillStyle = "#fffdf6";
                    roundRect(ctx, 290, 170, 180, 70, 10);
                    ctx.fill();
                    roundRect(ctx, 490, 170, 180, 70, 10);
                    ctx.fill();
                    ctx.fillStyle = "#c22525";
                    ctx.font = "800 18px 'Noto Sans Devanagari', sans-serif";
                    ctx.fillText("क्र.", 305, 198);
                    ctx.fillText("रु.", 505, 198);
                    ctx.fillStyle = "#2a1406";
                    ctx.font = "800 24px 'Noto Sans Devanagari', sans-serif";
                    ctx.fillText(String(cardMember.memberId || ""), 305, 228);
                    ctx.fillText("100", 505, 228);
                    ctx.fillStyle = "#f7e7c3";
                    roundRect(ctx, 290, 260, 640, 160, 12);
                    ctx.fill();
                    ctx.fillStyle = "#2a1608";
                    ctx.font = "700 26px 'Noto Sans Devanagari', sans-serif";
                    ctx.fillText((isEn() ? "Respected " : "मान्यवर श्री / सुश्री ") + cardMember.name, 310, 305);
                    ctx.fillText((isEn() ? "Mobile " : "मोबाइल ") + (cardMember.mobile || "—"), 310, 345);
                    ctx.fillText((isEn() ? "Date " : "दिनांक ") + dateText, 310, 385);
                    ctx.fillStyle = "#ffe8b0";
                    ctx.font = "700 22px 'Noto Sans Devanagari', sans-serif";
                    ctx.fillText(isEn() ? "Membership support received with thanks." : "सदस्यता सहयोग सधन्यवाद प्राप्त।", 56, 520);
                    ctx.fillText(isEn() ? "Shri Ram Phoolmali Samaj Kalyan Samiti" : "श्रीराम फुलमाली समाज कल्याण समिति", 56, 560);
                    done(canvas);
                });
            }

            function paintReceipt(done) {
                var canvas = document.createElement("canvas");
                canvas.width = 800;
                canvas.height = 980;
                var ctx = canvas.getContext("2d");
                ctx.fillStyle = "#fffdf8";
                ctx.fillRect(0, 0, 800, 980);
                ctx.fillStyle = "#0b3f91";
                ctx.fillRect(0, 0, 800, 150);
                ctx.fillStyle = "#ffffff";
                ctx.font = "800 36px 'Noto Sans Devanagari', sans-serif";
                ctx.fillText(isEn() ? "Membership receipt" : "सदस्यता की रसीद", 48, 88);
                var rows = [
                    [isEn() ? "Name" : "नाम", cardMember.name],
                    [isEn() ? "Member code" : "सदस्य कोड", cardMember.memberId],
                    [isEn() ? "Mobile" : "मोबाइल", cardMember.mobile || "—"],
                    [isEn() ? "Amount" : "राशि", "₹ " + cardMember.amount],
                    [isEn() ? "Method" : "तरीका", methodName(cardMember.method)],
                    [isEn() ? "Date" : "तारीख", dateText],
                    [isEn() ? "Receipt number" : "रसीद नंबर", cardMember.receiptNo]
                ];
                rows.forEach(function (row, index) {
                    var y = 230 + index * 100;
                    ctx.font = "600 24px 'Noto Sans Devanagari', sans-serif";
                    ctx.fillStyle = "#5c6b82";
                    ctx.fillText(row[0], 48, y);
                    ctx.font = "800 32px 'Noto Sans Devanagari', sans-serif";
                    ctx.fillStyle = "#172033";
                    ctx.fillText(String(row[1]), 48, y + 42);
                });
                done(canvas);
            }

            function downloadCanvas(canvas, filename) {
                var link = document.createElement("a");
                link.href = canvas.toDataURL("image/png");
                link.download = filename;
                link.click();
            }

            var downloadCardBtn = memberRoot.querySelector("[data-download-card]");
            if (downloadCardBtn) {
                downloadCardBtn.addEventListener("click", function () {
                    paintCard(function (canvas) {
                        downloadCanvas(canvas, cardMember.memberId + "-id-card.png");
                    });
                });
            }
            var downloadReceiptBtn = memberRoot.querySelector("[data-download-receipt]");
            if (downloadReceiptBtn) {
                downloadReceiptBtn.addEventListener("click", function () {
                    paintReceipt(function (canvas) {
                        downloadCanvas(canvas, cardMember.receiptNo + "-receipt.png");
                    });
                });
            }
        }
    }

    document.querySelectorAll("[data-print]").forEach(function (button) {
        button.addEventListener("click", function () {
            window.print();
        });
    });

    var feedbackEdit = document.querySelector("[data-feedback-edit]");
    var feedbackView = document.querySelector("[data-feedback-view]");
    var feedbackEditToggle = document.querySelector("[data-feedback-edit-toggle]");
    var feedbackEditCancel = document.querySelector("[data-feedback-edit-cancel]");
    if (feedbackEditToggle && feedbackEdit) {
        feedbackEditToggle.addEventListener("click", function () {
            feedbackEdit.hidden = false;
            if (feedbackView) feedbackView.hidden = true;
        });
    }
    if (feedbackEditCancel && feedbackEdit) {
        feedbackEditCancel.addEventListener("click", function () {
            feedbackEdit.hidden = true;
            if (feedbackView) feedbackView.hidden = false;
        });
    }

    var editPanel = document.querySelector("[data-edit-panel]");
    var editToggle = document.querySelector("[data-edit-toggle]");
    var editClose = document.querySelector("[data-edit-close]");
    function setEditOpen(open) {
        if (!editPanel) return;
        if (open) {
            editPanel.removeAttribute("hidden");
            if (editToggle) editToggle.setAttribute("aria-expanded", "true");
            var form = editPanel.querySelector("form");
            if (form) form.scrollIntoView({ behavior: "smooth", block: "start" });
        } else {
            editPanel.setAttribute("hidden", "");
            if (editToggle) editToggle.setAttribute("aria-expanded", "false");
        }
    }
    if (editToggle) {
        editToggle.addEventListener("click", function () {
            var open = editPanel && editPanel.hasAttribute("hidden");
            setEditOpen(open);
        });
    }
    if (editClose) {
        editClose.addEventListener("click", function () {
            setEditOpen(false);
        });
    }

    var photoInput = document.querySelector("[data-photo-input]");
    if (photoInput) {
        photoInput.addEventListener("change", function () {
            var file = photoInput.files && photoInput.files[0];
            var preview = document.querySelector("[data-photo-preview]");
            var empty = document.querySelector("[data-photo-empty]");
            if (!file || !preview) return;
            var url = URL.createObjectURL(file);
            preview.src = url;
            preview.hidden = false;
            if (empty) empty.hidden = true;
        });
    }

    var kyc = document.querySelector("[data-kyc]");
    if (kyc) {
        var video = kyc.querySelector("[data-kyc-video]");
        var still = kyc.querySelector("[data-kyc-still]");
        var guide = kyc.querySelector("[data-kyc-guide]");
        var live = kyc.querySelector("[data-kyc-live]");
        var after = kyc.querySelector("[data-kyc-after]");
        var error = kyc.querySelector("[data-kyc-error]");
        var codeNote = kyc.querySelector("[data-kyc-code]");
        var otpField = kyc.querySelector("[data-kyc-otp-field]");
        var verifyButton = kyc.querySelector("[data-kyc-verify]");
        var shot = null;
        var token = document.querySelector('meta[name="csrf-token"]');
        token = token ? token.getAttribute("content") : "";

        function kycError(text) {
            error.hidden = false;
            error.textContent = text;
        }

        function startCamera() {
            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                kycError(isEn() ? "This browser cannot open the camera." : "यह ब्राउज़र कैमरा नहीं खोल सकता।");
                return;
            }
            navigator.mediaDevices.getUserMedia({ video: { facingMode: "user" }, audio: false }).then(function (stream) {
                video.srcObject = stream;
                video.hidden = false;
                still.hidden = true;
                if (guide) {
                    guide.hidden = false;
                }
            }).catch(function () {
                kycError(isEn() ? "Allow the camera, then open this page again." : "कैमरे की अनुमति दें, फिर यह पेज फिर खोलें।");
            });
        }

        function stopCamera() {
            var stream = video.srcObject;
            if (stream) {
                stream.getTracks().forEach(function (track) { track.stop(); });
            }
        }

        startCamera();

        kyc.querySelector("[data-kyc-capture]").addEventListener("click", function () {
            if (!video.videoWidth) {
                return;
            }
            still.width = video.videoWidth;
            still.height = video.videoHeight;
            still.getContext("2d").drawImage(video, 0, 0);
            still.toBlob(function (blob) {
                shot = blob;
                still.hidden = false;
                video.hidden = true;
                if (guide) {
                    guide.hidden = true;
                }
                live.hidden = true;
                after.hidden = false;
                stopCamera();
            }, "image/jpeg", 0.9);
        });

        kyc.querySelector("[data-kyc-retake]").addEventListener("click", function () {
            shot = null;
            after.hidden = true;
            live.hidden = false;
            startCamera();
        });

        kyc.querySelector("[data-kyc-otp]").addEventListener("click", function () {
            var aadhaar = kyc.querySelector("[name=aadhaar]").value.trim();
            error.hidden = true;
            fetch("/profile/otp", {
                method: "POST",
                headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": token, "Accept": "application/json" },
                body: JSON.stringify({ aadhaar: aadhaar })
            }).then(function (response) {
                return response.json().then(function (body) { return { ok: response.ok, body: body }; });
            }).then(function (result) {
                if (!result.ok) {
                    kycError(isEn() ? "Enter a valid 12-digit Aadhaar number." : "सही 12 अंकों का आधार नंबर लिखें।");
                    return;
                }
                otpField.hidden = false;
                verifyButton.hidden = false;
                if (result.body.local_otp) {
                    codeNote.hidden = false;
                    codeNote.textContent = (isEn() ? "Local check code, not a UIDAI OTP: " : "लोकल जाँच कोड, UIDAI OTP नहीं: ") + result.body.local_otp;
                }
            });
        });

        verifyButton.addEventListener("click", function () {
            if (!shot) {
                kycError(isEn() ? "Capture a photo first." : "पहले फोटो कैप्चर करें।");
                return;
            }
            var body = new FormData();
            body.append("otp", kyc.querySelector("[name=otp]").value.trim());
            body.append("photo", shot, "kyc.jpg");
            fetch("/profile/kyc", {
                method: "POST",
                headers: { "X-CSRF-TOKEN": token, "Accept": "application/json" },
                body: body
            }).then(function (response) {
                return response.json().then(function (payload) { return { ok: response.ok, body: payload }; });
            }).then(function (result) {
                if (!result.ok) {
                    kycError(isEn() ? "The OTP is wrong or has expired." : "OTP गलत है या समय समाप्त हो गया।");
                    return;
                }
                window.location.href = result.body.redirect || "/member";
            });
        });
    }

    var form = document.querySelector("[data-contact]");
    if (form) {
        form.addEventListener("submit", function (event) {
            event.preventDefault();
            var ok = form.querySelector("[data-contact-ok]");
            if (ok) {
                ok.hidden = false;
            }
            form.reset();
        });
    }

    document.querySelectorAll("[data-admin-tab]").forEach(function (button) {
        button.addEventListener("click", function () {
            var id = button.getAttribute("data-admin-tab");
            document.querySelectorAll("[data-admin-tab]").forEach(function (item) {
                item.classList.toggle("is-selected", item === button);
            });
            document.querySelectorAll("[data-admin-panel]").forEach(function (panel) {
                panel.hidden = panel.getAttribute("data-admin-panel") !== id;
            });
        });
    });

    var registerForm = document.querySelector("[data-auth-register]");
    if (registerForm) {
        var sendOtpBtn = registerForm.querySelector("[data-send-otp]");
        var otpField = registerForm.querySelector("[data-otp-field]");
        var otpNote = registerForm.querySelector("[data-otp-note]");
        var otpError = registerForm.querySelector("[data-otp-error]");
        var registerSubmit = registerForm.querySelector("[data-register-submit]");

        sendOtpBtn.addEventListener("click", function () {
            otpError.hidden = true;
            var body = {
                name: registerForm.querySelector("[name=name]").value.trim(),
                email: registerForm.querySelector("[name=email]").value.trim(),
                mobile: registerForm.querySelector("[name=mobile]").value.trim(),
                password: registerForm.querySelector("[name=password]").value,
                password_confirmation: registerForm.querySelector("[name=password_confirmation]").value
            };
            fetch(window.samajRegisterOtp || "/register/otp", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken()
                },
                body: JSON.stringify(body)
            }).then(function (res) {
                return res.json().then(function (payload) {
                    return { ok: res.ok, status: res.status, body: payload };
                });
            }).then(function (result) {
                if (!result.ok) {
                    var msg = isEn() ? "Check the form fields and try again." : "फॉर्म की जानकारी जाँचकर फिर कोशिश करें।";
                    if (result.body && result.body.errors) {
                        var first = Object.keys(result.body.errors)[0];
                        if (first === "email") {
                            msg = isEn() ? "Email is invalid or already taken." : "ईमेल गलत है या पहले से दर्ज है।";
                        } else if (first === "mobile") {
                            msg = isEn() ? "Mobile is invalid or already taken." : "मोबाइल गलत है या पहले से दर्ज है।";
                        } else if (first === "password") {
                            msg = isEn() ? "Password must match and be at least 8 characters." : "पासवर्ड मेल खाना चाहिए और कम से कम 8 अक्षर का हो।";
                        }
                    }
                    otpError.hidden = false;
                    otpError.textContent = msg;
                    return;
                }
                otpField.hidden = false;
                registerSubmit.disabled = false;
                otpNote.hidden = false;
                if (result.body.local_otp) {
                    otpNote.textContent = (isEn()
                        ? "Local check code (not SMS): "
                        : "लोकल जाँच कोड (SMS नहीं): ") + result.body.local_otp;
                } else {
                    otpNote.textContent = isEn()
                        ? "OTP sent. Enter the 6-digit code."
                        : "OTP भेज दिया गया। 6 अंक लिखें।";
                }
            }).catch(function () {
                otpError.hidden = false;
                otpError.textContent = isEn() ? "Network error." : "नेटवर्क त्रुटि।";
            });
        });
    }

    var loginRoot = document.querySelector("[data-auth-login]");
    if (loginRoot) {
        var loginField = loginRoot.querySelector("[data-login-field]");
        var mirror = loginRoot.querySelector("[data-otp-login-mirror]");
        var sendLoginOtp = loginRoot.querySelector("[data-send-login-otp]");
        var loginOtpField = loginRoot.querySelector("[data-login-otp-field]");
        var loginOtpNote = loginRoot.querySelector("[data-login-otp-note]");
        var loginOtpError = loginRoot.querySelector("[data-login-otp-error]");
        var loginOtpSubmit = loginRoot.querySelector("[data-login-otp-submit]");

        function syncLoginMirror() {
            if (mirror && loginField) {
                mirror.value = loginField.value.trim();
            }
        }

        if (loginField) {
            loginField.addEventListener("input", syncLoginMirror);
            syncLoginMirror();
        }

        if (sendLoginOtp) {
            sendLoginOtp.addEventListener("click", function () {
                syncLoginMirror();
                loginOtpError.hidden = true;
                fetch(window.samajLoginOtp || "/login/otp", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": csrfToken()
                    },
                    body: JSON.stringify({ login: mirror ? mirror.value : "" })
                }).then(function (res) {
                    return res.json().then(function (payload) {
                        return { ok: res.ok, body: payload };
                    });
                }).then(function (result) {
                    if (!result.ok) {
                        loginOtpError.hidden = false;
                        loginOtpError.textContent = isEn()
                            ? "Account not found. Check mobile or email."
                            : "खाता नहीं मिला। मोबाइल या ईमेल जाँचें।";
                        return;
                    }
                    loginOtpField.hidden = false;
                    loginOtpSubmit.hidden = false;
                    loginOtpNote.hidden = false;
                    if (result.body.local_otp) {
                        loginOtpNote.textContent = (isEn()
                            ? "Local check code (not SMS): "
                            : "लोकल जाँच कोड (SMS नहीं): ") + result.body.local_otp;
                    } else {
                        loginOtpNote.textContent = isEn()
                            ? "OTP sent. Enter the 6-digit code."
                            : "OTP भेज दिया गया। 6 अंक लिखें।";
                    }
                }).catch(function () {
                    loginOtpError.hidden = false;
                    loginOtpError.textContent = isEn() ? "Network error." : "नेटवर्क त्रुटि।";
                });
            });
        }
    }
    var hero = document.querySelector("[data-home-slider]");
    if (hero) {
        var slides = Array.prototype.slice.call(hero.querySelectorAll("[data-slide]"));
        var dots = Array.prototype.slice.call(hero.querySelectorAll("[data-slide-dot]"));
        var index = 0;
        var timer = null;

        function show(i) {
            if (!slides.length) return;
            index = (i + slides.length) % slides.length;
            slides.forEach(function (slide, n) {
                slide.classList.toggle("is-active", n === index);
            });
            dots.forEach(function (dot, n) {
                dot.classList.toggle("is-active", n === index);
            });
        }

        function next() { show(index + 1); }
        function prev() { show(index - 1); }

        function start() {
            stop();
            if (slides.length < 2) return;
            timer = setInterval(next, 5500);
        }
        function stop() {
            if (timer) clearInterval(timer);
            timer = null;
        }

        dots.forEach(function (dot) {
            dot.addEventListener("click", function () {
                show(parseInt(dot.getAttribute("data-slide-dot"), 10) || 0);
                start();
            });
        });
        var prevBtn = hero.querySelector("[data-slide-prev]");
        var nextBtn = hero.querySelector("[data-slide-next]");
        if (prevBtn) prevBtn.addEventListener("click", function () { prev(); start(); });
        if (nextBtn) nextBtn.addEventListener("click", function () { next(); start(); });
        hero.addEventListener("mouseenter", stop);
        hero.addEventListener("mouseleave", start);
        start();
    }
})();
