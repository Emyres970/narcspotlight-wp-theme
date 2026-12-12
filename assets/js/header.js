(function () {
  function isEditorContext() {
    return (
      document.body.classList.contains('wp-admin') ||
      document.body.classList.contains('block-editor-iframe__body') ||
      document.documentElement.classList.contains('interface-interface-skeleton__html-container')
    );
  }

  function createSvg(paths, viewBox, className, size) {
    var svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    var dim = String(size || 20);
    svg.setAttribute('viewBox', viewBox || '0 0 24 24');
    svg.setAttribute('width', dim);
    svg.setAttribute('height', dim);
    svg.setAttribute('aria-hidden', 'true');
    svg.setAttribute('focusable', 'false');
    if (className) {
      svg.setAttribute('class', className);
    }
    paths.forEach(function (def) {
      var el = document.createElementNS('http://www.w3.org/2000/svg', def.tag);
      Object.keys(def.attrs).forEach(function (key) {
        el.setAttribute(key, def.attrs[key]);
      });
      svg.appendChild(el);
    });
    return svg;
  }

  function createSearchIcon() {
    return createSvg(
      [
        { tag: 'circle', attrs: { cx: '10.5', cy: '10.5', r: '6.5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' } },
        { tag: 'line', attrs: { x1: '15.2', y1: '15.2', x2: '20.5', y2: '20.5', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' } },
      ],
      '0 0 24 24',
      'sagely-icon-search',
      19
    );
  }

  function createHamburgerIcon() {
    return createSvg(
      [
        { tag: 'line', attrs: { x1: '3', y1: '6.5', x2: '21', y2: '6.5', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'square' } },
        { tag: 'line', attrs: { x1: '3', y1: '12', x2: '21', y2: '12', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'square' } },
        { tag: 'line', attrs: { x1: '3', y1: '17.5', x2: '21', y2: '17.5', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'square' } },
      ],
      '0 0 24 24',
      'sagely-icon-menu',
      20
    );
  }

  function createCloseIcon() {
    return createSvg(
      [
        { tag: 'line', attrs: { x1: '5', y1: '5', x2: '19', y2: '19', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'square' } },
        { tag: 'line', attrs: { x1: '19', y1: '5', x2: '5', y2: '19', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'square' } },
      ],
      '0 0 24 24',
      'sagely-icon-close',
      20
    );
  }

  function createChevronIcon() {
    return createSvg(
      [
        { tag: 'polyline', attrs: { points: '6 9 12 15 18 9', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.6', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' } },
      ],
      '0 0 24 24',
      'sagely-icon-chevron',
      17
    );
  }

  function getNavLabelText(el) {
    var labelEl = el.querySelector('.wp-block-navigation-item__label');
    return (labelEl ? labelEl.textContent : el.textContent).trim();
  }

  function stripInteractiveAttributes(el) {
    if (!el || !el.attributes) {
      return;
    }
    Array.prototype.slice.call(el.attributes).forEach(function (attr) {
      if (attr.name.indexOf('data-wp-') === 0) {
        el.removeAttribute(attr.name);
      }
    });
  }

  function buildMobileMenuList(sourceList) {
    var list = document.createElement('ul');
    list.className = 'sagely-mobile-drawer__list';

    if (!sourceList) {
      return list;
    }

    var items = Array.prototype.slice.call(sourceList.children);
    items.forEach(function (li) {
      if (li.tagName !== 'LI') {
        return;
      }

      var link = li.querySelector(':scope > a, :scope > button.wp-block-navigation-item__content, :scope > .wp-block-navigation-item__content');
      var subList = li.querySelector(':scope > ul');
      if (!link) {
        return;
      }

      var item = document.createElement('li');
      item.className = 'sagely-mobile-drawer__item';

      var row = document.createElement('div');
      row.className = 'sagely-mobile-drawer__row';

      var anchor = document.createElement('a');
      anchor.className = 'sagely-mobile-drawer__link';
      anchor.href = link.getAttribute('href') || '#';
      anchor.textContent = getNavLabelText(link);
      row.appendChild(anchor);

      if (subList) {
        item.classList.add('has-submenu');
        var subToggle = document.createElement('button');
        subToggle.type = 'button';
        subToggle.className = 'sagely-mobile-drawer__subtoggle';
        subToggle.setAttribute('aria-expanded', 'false');
        subToggle.setAttribute('aria-label', 'Toggle ' + anchor.textContent + ' submenu');
        subToggle.appendChild(createChevronIcon());
        row.appendChild(subToggle);

        var childMenu = document.createElement('ul');
        childMenu.className = 'sagely-mobile-drawer__sublist';
        childMenu.hidden = true;

        Array.prototype.slice.call(subList.children).forEach(function (subLi) {
          var subLink = subLi.querySelector('a, .wp-block-navigation-item__content');
          if (!subLink) {
            return;
          }
          var childItem = document.createElement('li');
          var childAnchor = document.createElement('a');
          childAnchor.className = 'sagely-mobile-drawer__sublink';
          childAnchor.href = subLink.getAttribute('href') || '#';
          childAnchor.textContent = getNavLabelText(subLink);
          childItem.appendChild(childAnchor);
          childMenu.appendChild(childItem);
        });

        function toggleSubmenu(e) {
          e.preventDefault();
          var expanded = subToggle.getAttribute('aria-expanded') === 'true';
          subToggle.setAttribute('aria-expanded', expanded ? 'false' : 'true');
          item.classList.toggle('is-sub-open', !expanded);
          childMenu.hidden = expanded;
        }

        subToggle.addEventListener('click', toggleSubmenu);
        if (anchor.getAttribute('href') === '#') {
          anchor.addEventListener('click', toggleSubmenu);
        }

        item.appendChild(row);
        item.appendChild(childMenu);
      } else {
        item.appendChild(row);
      }

      list.appendChild(item);
    });

    return list;
  }

  function initHeader() {
    if (!document.body || isEditorContext()) {
      return;
    }

    var header = document.querySelector('.sagely-header');
    var controls = header && header.querySelector('.sagely-header__controls');
    if (!header || !controls) {
      return;
    }

    header.classList.add('sagely-header--js-ready');

    // Normalize search trigger button icon to match Sagely Chic crisp magnifying glass
    var searchForm = controls.querySelector('.sagely-header-search');
    var searchTrigger = searchForm && searchForm.querySelector('.wp-block-search__button');
    var searchAction =
      (window.sagelyChicHeader && window.sagelyChicHeader.homeUrl) ||
      (searchForm && searchForm.getAttribute('action')) ||
      '/';

    if (searchForm) {
      stripInteractiveAttributes(searchForm);
      var nativeSearchInput = searchForm.querySelector('.wp-block-search__input');
      if (nativeSearchInput) {
        stripInteractiveAttributes(nativeSearchInput);
        nativeSearchInput.setAttribute('aria-hidden', 'true');
        nativeSearchInput.tabIndex = -1;
      }
    }

    if (searchTrigger) {
      stripInteractiveAttributes(searchTrigger);
      searchTrigger.innerHTML = '';
      searchTrigger.appendChild(createSearchIcon());
    }

    // Build mobile 3-line toggle button & slide-down dropdown card
    var sourceNavList = controls.querySelector('.wp-block-navigation__container');
    var mobileMenuList = buildMobileMenuList(sourceNavList);

    // Ensure WordPress native responsive navigation toggle (=) is completely suppressed
    Array.prototype.slice.call(controls.querySelectorAll('.wp-block-navigation__responsive-container-open')).forEach(function (nativeBtn) {
      nativeBtn.hidden = true;
      nativeBtn.setAttribute('aria-hidden', 'true');
      nativeBtn.style.display = 'none';
    });

    var menuToggle = document.createElement('button');
    menuToggle.type = 'button';
    menuToggle.className = 'sagely-mobile-toggle';
    menuToggle.setAttribute('aria-expanded', 'false');
    menuToggle.setAttribute('aria-label', 'Open menu');
    menuToggle.appendChild(createHamburgerIcon());
    menuToggle.appendChild(createCloseIcon());
    controls.appendChild(menuToggle);

    var drawer = document.createElement('div');
    drawer.className = 'sagely-mobile-drawer';
    drawer.hidden = true;

    var drawerCard = document.createElement('nav');
    drawerCard.className = 'sagely-mobile-drawer__card';
    drawerCard.setAttribute('aria-label', 'Mobile menu');
    drawerCard.appendChild(mobileMenuList);
    drawer.appendChild(drawerCard);
    header.appendChild(drawer);

    var menuCloseTimer = null;

    function openMenu() {
      closeSearch();
      if (menuCloseTimer) {
        clearTimeout(menuCloseTimer);
        menuCloseTimer = null;
      }
      drawer.hidden = false;
      menuToggle.setAttribute('aria-expanded', 'true');
      menuToggle.setAttribute('aria-label', 'Close menu');
      requestAnimationFrame(function () {
        header.classList.add('is-menu-open');
      });
    }

    function closeMenu() {
      if (drawer.hidden) {
        return;
      }
      header.classList.remove('is-menu-open');
      menuToggle.setAttribute('aria-expanded', 'false');
      menuToggle.setAttribute('aria-label', 'Open menu');
      menuCloseTimer = setTimeout(function () {
        if (!header.classList.contains('is-menu-open')) {
          drawer.hidden = true;
        }
      }, 220);
    }

    menuToggle.addEventListener('click', function (e) {
      e.stopPropagation();
      if (header.classList.contains('is-menu-open')) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    drawer.addEventListener('click', function (e) {
      var targetAnchor = e.target.closest('a');
      if (targetAnchor && targetAnchor.getAttribute('href') !== '#') {
        closeMenu();
      }
    });

    // Build blurred-backdrop search overlay modal
    var searchModal = document.createElement('div');
    searchModal.className = 'sagely-search-modal';
    searchModal.hidden = true;
    searchModal.setAttribute('role', 'dialog');
    searchModal.setAttribute('aria-modal', 'true');
    searchModal.setAttribute('aria-label', 'Site search');

    var modalForm = document.createElement('form');
    modalForm.className = 'sagely-search-modal__bar';
    modalForm.setAttribute('role', 'search');
    modalForm.setAttribute('method', 'get');
    modalForm.setAttribute('action', searchAction);

    var modalInput = document.createElement('input');
    modalInput.type = 'search';
    modalInput.name = 's';
    modalInput.className = 'sagely-search-modal__input';
    modalInput.placeholder = 'Search ...';
    modalInput.setAttribute('aria-label', 'Search');
    modalInput.autocomplete = 'off';

    var modalSubmit = document.createElement('button');
    modalSubmit.type = 'submit';
    modalSubmit.className = 'sagely-search-modal__submit';
    modalSubmit.setAttribute('aria-label', 'Submit search');
    modalSubmit.appendChild(createSearchIcon());

    modalForm.appendChild(modalInput);
    modalForm.appendChild(modalSubmit);
    searchModal.appendChild(modalForm);
    document.body.appendChild(searchModal);

    var searchCloseTimer = null;

    function openSearch() {
      closeMenu();
      if (searchCloseTimer) {
        clearTimeout(searchCloseTimer);
        searchCloseTimer = null;
      }
      searchModal.hidden = false;
      document.documentElement.classList.add('sagely-search-open');
      requestAnimationFrame(function () {
        searchModal.classList.add('is-open');
        try {
          modalInput.focus({ preventScroll: true });
        } catch (err) {
          modalInput.focus();
        }
      });
    }

    function closeSearch() {
      if (searchModal.hidden) {
        return;
      }
      searchModal.classList.remove('is-open');
      document.documentElement.classList.remove('sagely-search-open');
      searchCloseTimer = setTimeout(function () {
        if (!searchModal.classList.contains('is-open')) {
          searchModal.hidden = true;
        }
      }, 220);
    }

    if (searchTrigger) {
      searchTrigger.setAttribute('type', 'button');
      searchTrigger.addEventListener(
        'click',
        function (e) {
          e.preventDefault();
          e.stopPropagation();
          e.stopImmediatePropagation();
          if (searchModal.classList.contains('is-open')) {
            closeSearch();
          } else {
            openSearch();
          }
        },
        true
      );
    }

    if (searchForm) {
      searchForm.addEventListener(
        'submit',
        function (e) {
          e.preventDefault();
          e.stopPropagation();
          openSearch();
        },
        true
      );
    }

    searchModal.addEventListener('click', function (e) {
      if (e.target === searchModal) {
        closeSearch();
      }
    });

    document.addEventListener('click', function (e) {
      if (header.classList.contains('is-menu-open') && !header.contains(e.target)) {
        closeMenu();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        closeSearch();
        closeMenu();
      }
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth > 781) {
        closeMenu();
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHeader);
  } else {
    initHeader();
  }
})();
