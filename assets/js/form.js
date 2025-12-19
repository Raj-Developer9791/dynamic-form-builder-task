document.addEventListener("DOMContentLoaded", function () {

  const form = document.querySelector("form");

  if (!form) return;

  form.addEventListener("submit", function (e) {

    let valid = true;
    let firstError = null;

    document.querySelectorAll(".error-text").forEach(el => el.remove());

    const requiredFields = form.querySelectorAll(
      "input[required], textarea[required], select[required]"
    );

    requiredFields.forEach(field => {

      if (field.type === "radio") {
        const radios = form.querySelectorAll(`input[name="${field.name}"]`);
        const checked = [...radios].some(r => r.checked);
        if (!checked) {
          showError(radios[radios.length - 1], "This field is required");
          valid = false;
          if (!firstError) firstError = radios[0];
        }
      }

      else if (field.type === "checkbox") {
        const checkboxes = form.querySelectorAll(`input[name="${field.name}[]"]`);
        const checked = [...checkboxes].some(c => c.checked);
        if (!checked && field.hasAttribute("required")) {
          showError(checkboxes[checkboxes.length - 1], "Please select at least one option");
          valid = false;
          if (!firstError) firstError = checkboxes[0];
        }
      }

      else {
        if (!field.value.trim()) {
          showError(field, "This field is required");
          valid = false;
          if (!firstError) firstError = field;
        }
      }
    });

    if (!valid) {
      e.preventDefault();
      firstError.scrollIntoView({ behavior: "smooth", block: "center" });
    }

  });


  function showError(element, message) {
    const error = document.createElement("div");
    error.className = "error-text text-danger small mt-1";
    error.innerText = message;

    if (element.closest(".form-check")) {
      element.closest(".form-check").appendChild(error);
    } else {
      element.parentNode.appendChild(error);
    }

    element.classList.add("is-invalid");
  }

});
