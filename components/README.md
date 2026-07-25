# Shared components

Portal pages duplicate a consistent shell for static HTML (no build step):

- Sidebar: `#igaSidebar` with `.nav-section` and `.nav-link`
- Backdrop: `#sidebarBackdrop`
- Topbar: `#igaTopbar` with `#sidebarToggle`, theme toggle, notifications, avatar

When moving to a templating engine (PHP, Nunjucks, etc.), extract these into includes and replace the duplicated blocks.
