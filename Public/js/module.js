/* Puts the customer's last message under the question, where it can be read and shortened before it is sent. */
document.addEventListener("click", function (event) {
  var button = event.target.closest ? event.target.closest(".automatio-research-take") : null;
  if (!button) return;
  var box = button.parentNode.querySelector(".automatio-desk__text");
  if (!box || box.disabled) return;
  box.value = (box.value.trim() ? box.value.trim() + "\n\n" : "\n\n") + button.getAttribute("data-text");
  box.rows = 10;
  box.focus();
  box.setSelectionRange(0, 0);
});
