// BusyBee: remember whether the question bar is open or folded (2026-12-04).
// Skins draw the bar from an HTML slot after the page loads, so this watches for new bars as well as the ones in the first page.
(function () {
    'use strict';
    var KEY = 'busybee.folded';
    var read = function () { try { return localStorage.getItem(KEY) === '1'; } catch (error) { return false; } };
    var write = function (folded) { try { localStorage.setItem(KEY, folded ? '1' : '0'); } catch (error) { /* storage blocked */ } };

    function wire(toggle) {
        if (toggle.dataset.busybeeWired) return;
        toggle.dataset.busybeeWired = '1';
        toggle.open = !read();
        toggle.addEventListener('toggle', function () { write(!toggle.open); });
    }

    function scan(root) {
        if (!root.querySelectorAll) return;
        if (root.matches && root.matches('details.busybee-toggle')) wire(root);
        root.querySelectorAll('details.busybee-toggle').forEach(wire);
    }

    function start() {
        scan(document);
        new MutationObserver(function (records) {
            records.forEach(function (record) { record.addedNodes.forEach(function (node) { if (node.nodeType === 1) scan(node); }); });
        }).observe(document.body, { childList: true, subtree: true });
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
})();
