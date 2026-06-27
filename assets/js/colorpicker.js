/**
 * colorpicker.js — ByteFusion Web
 * Keeps input[type=color] and hex text inputs in sync.
 * No dependencies. Runs on DOMContentLoaded.
 */
(function () {
    "use strict";

    function isValidHex(val) {
        return /^#[0-9a-fA-F]{6}$/.test(val);
    }

    function init() {
        // All color pickers on the page
        var pickers = document.querySelectorAll(".color-picker");

        pickers.forEach(function (picker) {
            var targetId = picker.getAttribute("data-target");
            var textInput = document.getElementById(targetId);

            if (!textInput) return;

            // Picker → text
            picker.addEventListener("input", function () {
                textInput.value = picker.value.toUpperCase();
                textInput.dispatchEvent(new Event("change"));
            });

            // Text → picker
            textInput.addEventListener("input", function () {
                var val = textInput.value.trim();
                if (!val.startsWith("#")) val = "#" + val;
                if (isValidHex(val)) {
                    picker.value = val.toLowerCase();
                    textInput.style.borderColor = "";
                } else {
                    textInput.style.borderColor = "#dc2626";
                }
            });

            textInput.addEventListener("blur", function () {
                var val = textInput.value.trim();
                if (!val.startsWith("#")) val = "#" + val;
                if (isValidHex(val)) {
                    textInput.value = val.toUpperCase();
                    picker.value   = val.toLowerCase();
                    textInput.style.borderColor = "";
                }
            });
        });

        // Also sync checkbox-cards visual state on click
        var checkboxCards = document.querySelectorAll(".checkbox-card input[type=checkbox]");
        checkboxCards.forEach(function (cb) {
            var card = cb.closest(".checkbox-card");
            if (!card) return;
            cb.addEventListener("change", function () {
                card.classList.toggle("checked", cb.checked);
            });
        });
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
