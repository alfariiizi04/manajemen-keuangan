//
import "./rupiah";

// ikon mata untuk melihat/menyembunyikan password
const svg = (paths) =>
    `<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${paths}</svg>`;
const eye =
    '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>';
const eyeIcon = svg(eye);
const eyeOffIcon = svg(eye + '<path d="M4 4l16 16"/>');

document.querySelectorAll('input[type="password"]').forEach((input) => {
    const wrapper = document.createElement("span");
    wrapper.className = "relative block";
    input.before(wrapper);
    wrapper.append(input);
    input.classList.add("pr-12");

    const button = document.createElement("button");
    button.type = "button";
    button.className =
        "absolute inset-y-0 right-3 mt-1 flex cursor-pointer items-center text-slate-500 hover:text-blue-600";
    wrapper.append(button);

    const render = () => {
        const hidden = input.type === "password";
        button.innerHTML = hidden ? eyeIcon : eyeOffIcon;
        button.setAttribute(
            "aria-label",
            hidden ? "Lihat password" : "Sembunyikan password",
        );
    };
    render();

    button.addEventListener("click", () => {
        input.type = input.type === "password" ? "text" : "password";
        render();
    });
});
