/**
 * FAQ – otwarcie pytania zamyka pozostałe, ale tylko w obrębie tego samego bloku
 */
document.querySelectorAll('.b-faq').forEach((section) => {
  const checks = section.querySelectorAll('.tab-check');

  checks.forEach((check) => {
    check.addEventListener('change', () => {
      if (!check.checked) return;

      checks.forEach((other) => {
        if (other !== check) other.checked = false;
      });
    });
  });
});
