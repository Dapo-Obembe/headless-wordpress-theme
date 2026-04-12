export const registerThemeStore = (Alpine) => {
  Alpine.store("theme", {
    isDark: false,

    init() {
      this.isDark =
        localStorage.getItem("theme-mode") === "dark" ||
        (!localStorage.getItem("theme-mode") &&
          window.matchMedia("(prefers-color-scheme: dark)").matches);
      this.apply();
    },

    toggle() {
      this.isDark = !this.isDark;
      localStorage.setItem("theme-mode", this.isDark ? "dark" : "light");
      this.apply();
    },

    apply() {
      document.documentElement.classList.toggle("dark", this.isDark);
    },
  });
};
