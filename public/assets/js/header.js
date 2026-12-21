document.addEventListener("DOMContentLoaded", function () {

  /* ============================
     BURGER MENU
  ============================ */
  const burger = document.getElementById("burger");
  const drawer = document.getElementById("mobile-drawer");
  const backdrop = document.getElementById("backdrop");

  if (burger && drawer && backdrop) {
    const siteHeader = document.querySelector(".site-header");

    // Tawk chat bubble sits above everything: hide it while the menu is open.
    const setChatHidden = (hidden) => {
      try {
        const t = window.Tawk_API;
        if (t && typeof t.hideWidget === "function") {
          hidden ? t.hideWidget() : t.showWidget();
        }
      } catch (e) { /* chat not loaded (no consent yet) */ }
    };

    const setMenu = (open) => {
      if (open && siteHeader) {
        // Menu starts right under the header (logo + close button stay visible).
        const bottom = Math.max(0, Math.round(siteHeader.getBoundingClientRect().bottom));
        drawer.style.setProperty("--gls-header-h", bottom + "px");
      }
      burger.classList.toggle("open", open);
      drawer.classList.toggle("open", open);
      backdrop.classList.toggle("active", open);
      burger.setAttribute("aria-expanded", open ? "true" : "false");
      document.documentElement.classList.toggle("gls-menu-open", open);
      setChatHidden(open);
    };

    burger.addEventListener("click", () => setMenu(!drawer.classList.contains("open")));

    burger.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        setMenu(!drawer.classList.contains("open"));
      }
    });

    backdrop.addEventListener("click", () => setMenu(false));

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && drawer.classList.contains("open")) setMenu(false);
    });

    // Tapping a link (or "Inscription", which opens a modal) closes the menu.
    drawer.querySelectorAll("a").forEach((a) => {
      a.addEventListener("click", () => setMenu(false));
    });

    // Rotating to landscape / resizing to desktop: never leave a stuck menu.
    window.matchMedia("(min-width: 992px)").addEventListener("change", (mq) => {
      if (mq.matches) setMenu(false);
    });
  }

  /* ============================
     MOBILE MENU ACCORDION – MAIN (À propos, Cours…)
  ============================ */
  const menuItems = document.querySelectorAll("#mobile-drawer .menu-item");

  menuItems.forEach(item => {
    const label = item.querySelector(".menu-label");
    if (!label) return;

    label.addEventListener("click", function () {
      const isOpen = item.classList.contains("open");

      // Ferme tous les autres
      menuItems.forEach(i => i.classList.remove("open"));

      // Ouvre celui cliqué (ou referme si déjà ouvert)
      if (!isOpen) {
        item.classList.add("open");
      }
    });
  });

  /* ============================
     SUB ACCORDION – Nos centres, Niveaux
  ============================ */
  const subGroups = document.querySelectorAll("#mobile-drawer .submenu-group");

  subGroups.forEach(group => {
    const title = group.querySelector(".submenu-title");
    if (!title) return;

    title.addEventListener("click", function (e) {
      e.stopPropagation(); // empêche ouverture du parent
      group.classList.toggle("open");
    });
  });

  /* ============================
     STICKY HEADER
  ============================ */
  const header = document.querySelector(".site-header");
  if (header) {
    const offset = header.offsetTop;
    window.addEventListener("scroll", () => {
      header.classList.toggle("is-fixed", window.scrollY > offset);
    });
  }

  /* ============================
     LANGUAGE SWITCHER
  ============================ */
  document.querySelectorAll(".nav-lang-btn").forEach(btn => {
    btn.addEventListener("click", function () {
      document.querySelectorAll(".nav-lang-btn").forEach(b => {
        b.classList.remove("active-lang");
      });

      this.classList.add("active-lang");
      // redirection automatique via href
    });
  });

});
// Sticky Header
document.addEventListener("DOMContentLoaded", function() {
            const header = document.querySelector('.site-header');
            const stickyOffset = header.offsetTop;

            window.addEventListener('scroll', function() {
                if (window.pageYOffset > stickyOffset) {
                    header.classList.add('is-fixed');
                } else {
                    header.classList.remove('is-fixed');
                }
            });
        });