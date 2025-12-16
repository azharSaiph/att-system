document.addEventListener('DOMContentLoaded', function(){
  var toggle = document.getElementById('sidebarToggle');
  var sidebar = document.getElementById('sidebar');

  function removeOverlay(){
    var ov = document.getElementById('sidebarOverlay'); if(ov) ov.remove();
  }

  function ensureOverlay(){
    var ov = document.getElementById('sidebarOverlay');
    if(!ov){
      ov = document.createElement('div');
      ov.id = 'sidebarOverlay';
      ov.style.position = 'fixed';
      ov.style.left = '0';
      ov.style.top = '0';
      ov.style.width = '100%';
      ov.style.height = '100%';
      ov.style.background = 'rgba(0,0,0,0.35)';
      ov.style.zIndex = '1048';
      document.body.appendChild(ov);
      ov.addEventListener('click', function(){ if(sidebar) sidebar.classList.remove('show'); removeOverlay(); });
    }
  }

  if (toggle && sidebar){
    toggle.addEventListener('click', function(e){
      e.preventDefault();
      sidebar.classList.toggle('show');
      if (sidebar.classList.contains('show')) ensureOverlay(); else removeOverlay();
    });
  }

  // Also attach to any element with class .sidebar-toggle (for future buttons)
  document.querySelectorAll('.sidebar-toggle').forEach(function(btn){
    btn.addEventListener('click', function(e){ e.preventDefault(); if(sidebar) sidebar.classList.toggle('show'); if(sidebar && sidebar.classList.contains('show')) ensureOverlay(); else removeOverlay(); });
  });

  // Clean up when resizing to desktop
  window.addEventListener('resize', function(){ if(window.innerWidth > 767){ if(sidebar) sidebar.classList.remove('show'); removeOverlay(); } });
});