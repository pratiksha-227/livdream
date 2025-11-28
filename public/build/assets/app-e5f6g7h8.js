// Basic Alpine.js functionality
(function() {
  // Simple Alpine.js polyfill for basic functionality
  window.Alpine = window.Alpine || {};
  window.Alpine.start = function() {
    document.querySelectorAll('[x-data]').forEach(function(el) {
      try {
        const data = eval('(' + el.getAttribute('x-data') + ')');
        el._x_data = data;
        
        // Handle x-text
        el.querySelectorAll('[x-text]').forEach(function(textEl) {
          const prop = textEl.getAttribute('x-text');
          if (data[prop]) {
            textEl.textContent = data[prop];
          }
        });
        
        // Handle x-show
        el.querySelectorAll('[x-show]').forEach(function(showEl) {
          const prop = showEl.getAttribute('x-show');
          if (!data[prop]) {
            showEl.style.display = 'none';
          }
        });
      } catch (e) {
        console.error('Error initializing Alpine component', e);
      }
    });
  };
  
  // Start Alpine when DOM is ready
  document.addEventListener('DOMContentLoaded', function() {
    window.Alpine.start();
  });
})(); 