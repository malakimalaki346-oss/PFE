@props(['darkMode' => false])

<button x-data="{
    darkMode: localStorage.getItem('darkMode') === 'true',
    init() {
        this.applyTheme();
        this.$watch('darkMode', value => {
            localStorage.setItem('darkMode', value);
            this.applyTheme();
        });
    },
    applyTheme() {
        if (this.darkMode) {
            document.documentElement.setAttribute('data-theme', 'dark');
        } else {
            document.documentElement.setAttribute('data-theme', 'light');
        }
    },
    toggle() {
        this.darkMode = !this.darkMode;
    }
}" x-init="init()" @click="toggle()"
    class="relative inline-flex h-8 w-14 items-center rounded-full transition-colors duration-300 focus:outline-none"
    :class="darkMode ? 'bg-orange-600' : 'bg-gray-300'">
    <span
        class="inline-block h-6 w-6 transform rounded-full bg-white transition-transform duration-300 flex items-center justify-center"
        :class="darkMode ? 'translate-x-7' : 'translate-x-1'">
        <i :class="darkMode ? 'fas fa-moon text-orange-600' : 'fas fa-sun text-yellow-500'" class="text-sm"></i>
    </span>
</button>
