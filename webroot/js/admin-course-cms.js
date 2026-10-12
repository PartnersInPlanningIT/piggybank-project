document.addEventListener("DOMContentLoaded", () => {
    document
        .querySelectorAll("[data-block-type-select]")
        .forEach((select) => {
            const form = select.closest("form");

            if (!form) {
                return;
            }

            const groups = Array.from(
                form.querySelectorAll("[data-block-fields]"),
            );
            const previews = Array.from(
                form.querySelectorAll("[data-block-preview]"),
            );

            const groupForType = (type) => {
                if (
                    type === "text" ||
                    type === "key_concept" ||
                    type === "example" ||
                    type === "callout"
                ) {
                    return "simple";
                }

                if (type === "list" || type === "steps") {
                    return "list";
                }

                if (type === "comparison") {
                    return "comparison";
                }

                if (type === "table") {
                    return "table";
                }

                return "simple";
            };

            const updateFields = () => {
                const activeGroup = groupForType(select.value);

                groups.forEach((group) => {
                    const isActive =
                        group.getAttribute("data-block-fields") ===
                        activeGroup;

                    group.hidden = !isActive;

                    group
                        .querySelectorAll("input, textarea, select")
                        .forEach((field) => {
                            field.disabled = !isActive;
                        });
                });

                previews.forEach((preview) => {
                    preview.hidden =
                        preview.getAttribute("data-block-preview") !==
                        select.value;
                });
            };

            select.addEventListener("change", updateFields);
            updateFields();
        });
});
