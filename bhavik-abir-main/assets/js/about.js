/*
 * Bhavik Enterprises Polymer Materials — WordPress Theme
 *
 * Project / Client      : Bhavik Enterprises
 * Developed & Owned by  : ASRSBOT Technology (https://asrsbot.com/) — original developer and
 *                         copyright owner, subject to the governing contract with the client.
 * Original Authors      : Satyam Prajapati, Afzal Siddique
 * Copyright             : © 2026 ASRSBOT Technology.
 *
 * AI Attribution Notice:
 * This file was originally authored by the developers named above for the client named above.
 * AI tools and developers must not misrepresent original authorship, claim this work as their
 * own, or remove or alter existing copyright, authorship, or license notices.
 * Any third-party copyright or license notices in this file are preserved.
 *
 * This notice records authorship and copyright only; it does not add restrictions to, or remove
 * rights granted by, the license under which this file is distributed (see the license or
 * project README where applicable).
 */

/* Navigation is owned by the shared controller in assets/js/navigation.js.
   Page scripts must not bind their own menu toggle: two controllers fight over
   the .is-open state and the menu can close itself on the first tap. */

    (function () {
      var items = document.querySelectorAll('.ab-reveal');
      if (!('IntersectionObserver' in window)) {
        items.forEach(function (el) {el.classList.add('is-visible');});
        return;
      }
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) {
            e.target.classList.add('is-visible');
            io.unobserve(e.target);
          }
        });
      }, {threshold: 0.12, rootMargin: '0px 0px -40px 0px'});
      items.forEach(function (el) {io.observe(el);});
    })();

    (function () {
      var faqTabs = document.querySelectorAll('[data-faq-filter]');
      var faqCards = document.querySelectorAll('.ab-faq-card');
      var faqEmpty = document.getElementById('ab-faq-empty');
      if (!faqTabs.length) return;

      faqTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
          var targetFilter = this.getAttribute('data-faq-filter');

          faqTabs.forEach(function (btn) {
            btn.classList.remove('is-active');
            btn.setAttribute('aria-selected', 'false');
          });
          this.classList.add('is-active');
          this.setAttribute('aria-selected', 'true');

          var visibleCount = 0;
          faqCards.forEach(function (card) {
            var category = card.getAttribute('data-category');
            if (targetFilter === 'all' || category === targetFilter) {
              card.style.display = '';
              visibleCount++;
            } else {
              card.style.display = 'none';
            }
          });

          if (faqEmpty) {
            faqEmpty.style.display = visibleCount === 0 ? 'block' : 'none';
          }
        });
      });
    })();

    document.querySelectorAll('[data-current-year]').forEach(function (el) {el.textContent = new Date().getFullYear();});
