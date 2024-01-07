const inputs = document.querySelectorAll(".otp > input"),
    button = document.querySelector(".btn");
window.addEventListener("load", () => inputs[0].focus()),
    button.setAttribute("disabled", "disabled"),
    inputs[0].addEventListener("paste", function (t) {
        t.preventDefault();
        const e = (t.clipboardData || window.clipboardData).getData("text"),
            i = inputs.length;
        for (let t = 0; t < i; t++) t < e.length ? ((inputs[t].value = e[t]), inputs[t].removeAttribute("disabled"), inputs[t].focus) : ((inputs[t].value = ""), inputs[t].focus);
    }),
    inputs.forEach((t, e) => {
        t.addEventListener("keyup", (i) => {
            const n = t,
                u = t.nextElementSibling,
                s = t.previousElementSibling;
            if (n.value.length > 1) return void (n.value = "");
            u && u.hasAttribute("disabled") && "" !== n.value && (u.removeAttribute("disabled"), u.focus()),
                "Backspace" === i.key &&
                    inputs.forEach((t, i) => {
                        e <= i && s && (t.setAttribute("disabled", !0), (t.value = ""), s.focus());
                    }),
                button.classList.remove("active"),
                button.setAttribute("disabled", "disabled");
            const a = inputs.length;
            return inputs[a - 1].disabled || "" === inputs[a - 1].value ? void 0 : (button.classList.add("active"), void button.removeAttribute("disabled"));
        });
    });
