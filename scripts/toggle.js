
  const tabs = document.querySelectorAll('.tab-button');
  const boxes = document.querySelectorAll('.logbox');

  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      // Remove active class from all tabs
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      // Hide all boxes
      boxes.forEach(box => box.style.display = 'none');

      // Show selected box
      const target = document.getElementById(tab.dataset.target);
      target.style.display = 'block';
    });
  });
