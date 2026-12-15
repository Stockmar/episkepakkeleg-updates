(() => {
    "use strict";

    const d10 = () => Math.floor(Math.random() * 10) + 1;

    function setDieValue(dieNumber, value) {
        if (!dieNumber) {
            return;
        }

        const number = Math.max(1, Math.min(10, Number(value) || 10));
        const position = ((number - 1) / 9) * 100;

        dieNumber.style.setProperty("--dice-position", `${position}%`);
        dieNumber.setAttribute("aria-label", String(number));
    }

    function findResult(module, total) {
        for (const row of module.querySelectorAll(".hero-dice__row")) {
            const min = row.hasAttribute("data-min") ? Number(row.dataset.min) : -Infinity;
            const max = row.hasAttribute("data-max") ? Number(row.dataset.max) : Infinity;

            if (total >= min && total <= max) {
                return row;
            }
        }

        return null;
    }

    function setAllText(module, selector, value) {
        module.querySelectorAll(selector).forEach((element) => {
            element.textContent = value;
        });
    }

    function init(module) {
        const rollButton = module.querySelector(".hero-dice__roll-button");
        const resetButton = module.querySelector(".hero-dice__reset-button");
        const minusButton = module.querySelector(".hero-dice__modifier-button--minus");
        const plusButton = module.querySelector(".hero-dice__modifier-button--plus");
        const modifierInput = module.querySelector(".hero-dice__modifier-input");
        const dieNumber = module.querySelector(".hero-dice__die-number");
        const resultBox = module.querySelector(".hero-dice__result");
        const resultImage = module.querySelector(".hero-dice__result-image");

        if (!rollButton || !modifierInput || !resultBox) {
            return;
        }

        const minMod = Number(module.dataset.modifierMin ?? -5);
        const maxMod = Number(module.dataset.modifierMax ?? 5);

        setDieValue(dieNumber, 10);

        function getModifier() {
            let modifier = parseInt(modifierInput.value, 10);

            if (Number.isNaN(modifier)) {
                modifier = 0;
            }

            modifier = Math.max(minMod, Math.min(maxMod, modifier));
            modifierInput.value = modifier;

            return modifier;
        }

        function setModifier(value) {
            const modifier = Math.max(minMod, Math.min(maxMod, value));
            modifierInput.value = modifier;
        }

        minusButton?.addEventListener("click", () => {
            setModifier(getModifier() - 1);
        });

        plusButton?.addEventListener("click", () => {
            setModifier(getModifier() + 1);
        });

        resetButton?.addEventListener("click", () => {
            setModifier(0);

            module.querySelectorAll(".hero-dice__row.is-active").forEach((row) => {
                row.classList.remove("is-active");
            });

            resultBox.classList.add("is-empty");

            setAllText(module, ".hero-dice__raw-roll", "–");
            setAllText(module, ".hero-dice__modifier-result", "+0");
            setAllText(module, ".hero-dice__total", "–");
            module.querySelector(".hero-dice__result-title").textContent = "";
            module.querySelector(".hero-dice__result-text").innerHTML = "";

            if (resultImage) {
                resultImage.removeAttribute("src");
                resultImage.alt = "";
                resultImage.hidden = true;
            }

            setDieValue(dieNumber, 10);
        });

        rollButton.addEventListener("click", () => {
            const modifier = getModifier();

            module.querySelectorAll(".hero-dice__row.is-active").forEach((row) => {
                row.classList.remove("is-active");
            });

            rollButton.disabled = true;
            module.classList.add("is-rolling");

            window.setTimeout(() => {
                try {
                    const roll = d10();
                    const total = roll + modifier;
                    const row = findResult(module, total);

                    setDieValue(dieNumber, roll);

                    setAllText(module, ".hero-dice__raw-roll", roll);
                    setAllText(
                        module,
                        ".hero-dice__modifier-result",
                        modifier >= 0 ? `+${modifier}` : modifier
                    );
                    setAllText(module, ".hero-dice__total", total);

                    resultBox.classList.remove("is-empty");

                    if (row) {
                    const title = row.querySelector(".hero-dice__rule h3");
                    const text = row.querySelector(".hero-dice__rule-text");
                    const image = row.dataset.image || "";

                    module.querySelector(".hero-dice__result-title").textContent =
                        title?.textContent.trim() ?? "";

                    module.querySelector(".hero-dice__result-text").innerHTML =
                        text?.innerHTML.trim() ?? "";

                    if (resultImage) {
                        if (image) {
                            resultImage.src = image;
                            resultImage.alt = title?.textContent.trim() ?? "Resultat";
                            resultImage.hidden = false;
                        } else {
                            resultImage.removeAttribute("src");
                            resultImage.alt = "";
                            resultImage.hidden = true;
                        }
                    }

                        if (!row.closest(".hero-dice__rules-source")) {
                            row.classList.add("is-active");
                        }
                    }
                } finally {
                    module.classList.remove("is-rolling");
                    rollButton.disabled = false;
                }
            }, 650);
        });
    }

    document.addEventListener("DOMContentLoaded", () => {
        document.querySelectorAll(".hero-dice").forEach(init);
    });
})();

/* Smooth anchor scrolling inside Hero Dice */
document.addEventListener("click", (event) => {
    const link = event.target.closest(".hero-dice a[href^='#']");

    if (!link) return;

    const href = link.getAttribute("href");

    if (!href || href === "#") return;

    let target;

    try {
        target = document.querySelector(href);
    } catch (error) {
        return;
    }

    if (!target) return;

    event.preventDefault();

    target.scrollIntoView({
        behavior: "smooth",
        block: "start"
    });
});
