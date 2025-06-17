document.addEventListener('alpine:init', () => {
    Alpine.data('navigation', () => ({
        init() {
            this.$watch('$store.global.showSettingsModal', (value) => {
                if (value) {
                    this.$dispatch('open-settings-modal');
                }
            });
            
            this.$el.addEventListener('open-settings-modal', () => {
                if (window.inventoryApp) {
                    window.inventoryApp().showSettingsModal = true;
                }
            });
        }
    }));
}); 