/**
 * This script is used to load the accessibility widget from CookieYes.
 * It initializes the widget with specific configurations such as icon ID, position, language settings, and keyboard shortcut.
 * https://www.cookieyes.com/product/accessibility-widget/
 */

document.addEventListener("DOMContentLoaded", () => {
    (function (w, d, s, u, o) {
        w._cyA11yConfig = {
            iconId: "default",
            position: {
                mobile: "bottom-right",
                desktop: "bottom-right",
            },
            language: {
                default: "en",
                selected: [],
            },
            keyboard: {
                enabled: true,
                shortcut: "alt+a",
            },
        };
        var js = d.createElement(s),
            fjs = d.getElementsByTagName(s)[0];
        js.src = u;
        js.async = true;
        fjs.parentNode.insertBefore(js, fjs);
    })(
        window,
        document,
        "script",
        "https://cdn-cookieyes.com/widgets/accessibility.js?id=1fe42d46-9788-4d20-9a98-858d8b569e7d",
    );
});
