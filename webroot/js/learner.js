document.addEventListener("DOMContentLoaded", () => {
    const header = document.querySelector(".learner-page .site-nav");
    const workspace = document.querySelector(".learner-dashboard");

    if (!header || !workspace) {
        return;
    }

    // Keep the sidebar and mobile toolbar directly below the shared header,
    // including when navigation wraps or the learner zooms the page.
    const updateHeaderHeight = () => {
        workspace.style.setProperty(
            "--learner-public-header-height",
            `${header.getBoundingClientRect().height}px`,
        );
    };

    updateHeaderHeight();
    new ResizeObserver(updateHeaderHeight).observe(header);
});
