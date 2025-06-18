function inventoryApp(initialItems = []) {
    const items = initialItems.length > 0 ? initialItems : (window.inventoryData || []);
    return {
        items: items,
        filteredItems: [],
        searchTerm: '',
        filters: {
            category: '',
            type: '',
            location: ''
        },
        showCreateModal: false,
        showEditModal: false,
        showDetailModal: false,
        showSettingsModal: false,
        settings: {
            categories: ['A/V', 'General', 'Power'],
            types: ['Cable', 'Device', 'Accessory'],
            locations: ['Box A', 'Box B', 'Box C']
        },
        newItem: {
            name: '',
            category: '',
            type: '',
            location: '',
            amount: 1,
            description: '',
            picture: null,
            imagePreview: null,
            linkedItemIds: []
        },
        editingItem: {
            linkedItemIds: []
        },
        viewingItem: {},

        init() {
            this.filteredItems = this.items;
            this.loadSettings();
            
            this.$el.addEventListener('open-settings-modal', () => {
                this.showSettingsModal = true;
            });
            
            document.addEventListener('open-settings-modal', () => {
                this.showSettingsModal = true;
            });
            
            window.inventoryApp = () => this;
        },

        loadSettings() {
            const savedSettings = localStorage.getItem('inventorySettings');
            if (savedSettings) {
                this.settings = JSON.parse(savedSettings);
            }
        },

        saveSettings() {
            localStorage.setItem('inventorySettings', JSON.stringify(this.settings));
            this.showSettingsModal = false;
        },

        addCategory() {
            this.settings.categories.push('New Category');
        },

        addType() {
            this.settings.types.push('New Type');
        },

        addLocation() {
            this.settings.locations.push('New Location');
        },

        removeCategory(index) {
            this.settings.categories.splice(index, 1);
        },

        removeType(index) {
            this.settings.types.splice(index, 1);
        },

        removeLocation(index) {
            this.settings.locations.splice(index, 1);
        },

        filterItems() {
            this.filteredItems = this.items.filter(item => {
                const matchesSearch = !this.searchTerm || 
                    item.name.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                    (item.description && item.description.toLowerCase().includes(this.searchTerm.toLowerCase()));
                
                const matchesCategory = !this.filters.category || item.category === this.filters.category;
                const matchesType = !this.filters.type || item.type === this.filters.type;
                const matchesLocation = !this.filters.location || item.location === this.filters.location;
                
                return matchesSearch && matchesCategory && matchesType && matchesLocation;
            });
        },

        handleImageUpload(event, type) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    if (type === 'new') {
                        this.newItem.imagePreview = e.target.result;
                        this.newItem.picture = file;
                    } else {
                        this.editingItem.imagePreview = e.target.result;
                        this.editingItem.picture = file;
                    }
                };
                reader.readAsDataURL(file);
            }
        },

        editItem(item) {
            this.editingItem = { 
                ...item,
                linkedItemIds: item.linked_items ? item.linked_items.map(li => li.id.toString()) : []
            };
            this.showEditModal = true;
        },

        async createItem() {
            try {
                const formData = new FormData();
                formData.append('name', this.newItem.name);
                formData.append('category', this.newItem.category);
                formData.append('type', this.newItem.type);
                formData.append('location', this.newItem.location);
                formData.append('amount', this.newItem.amount);
                formData.append('description', this.newItem.description || '');
                formData.append('linked_item_ids', JSON.stringify(this.newItem.linkedItemIds.filter(id => id)));
                
                if (this.newItem.picture) {
                    formData.append('picture', this.newItem.picture);
                }

                const response = await fetch('/inventory', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });
                
                if (response.ok) {
                    const createdItem = await response.json();
                    this.items.push(createdItem);
                    this.filterItems();
                    this.showCreateModal = false;
                    this.newItem = { 
                        name: '', 
                        category: '', 
                        type: '', 
                        location: '', 
                        amount: 1, 
                        description: '', 
                        picture: null, 
                        imagePreview: null,
                        linkedItemIds: []
                    };
                }
            } catch (error) {
                console.error('Error creating item:', error);
            }
        },

        async updateItem() {
            try {
                const formData = new FormData();
                formData.append('_method', 'PUT');
                formData.append('name', this.editingItem.name);
                formData.append('category', this.editingItem.category);
                formData.append('type', this.editingItem.type);
                formData.append('location', this.editingItem.location);
                formData.append('amount', this.editingItem.amount);
                formData.append('description', this.editingItem.description || '');
                formData.append('linked_item_ids', JSON.stringify(this.editingItem.linkedItemIds.filter(id => id)));
                
                if (this.editingItem.picture && typeof this.editingItem.picture !== 'string') {
                    formData.append('picture', this.editingItem.picture);
                }

                const response = await fetch(`/inventory/${this.editingItem.id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: formData
                });
                
                if (response.ok) {
                    const updatedItem = await response.json();
                    const index = this.items.findIndex(item => item.id === updatedItem.id);
                    if (index !== -1) {
                        this.items[index] = updatedItem;
                        this.filterItems();
                    }
                    this.showEditModal = false;
                }
            } catch (error) {
                console.error('Error updating item:', error);
            }
        },

        viewItem(item) {
            this.viewingItem = item;
            this.showDetailModal = true;
        },

        openLinkedItem(linkedItem) {
            this.viewingItem = linkedItem;
            this.showDetailModal = true;
        },

        async deleteItem(item) {
            if (!confirm('Are you sure you want to delete this item?')) {
                return;
            }

            try {
                const response = await fetch(`/inventory/${item.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const index = this.items.findIndex(i => i.id === item.id);
                    if (index !== -1) {
                        this.items.splice(index, 1);
                        this.filterItems();
                    }
                    this.showDetailModal = false;
                }
            } catch (error) {
                console.error('Error deleting item:', error);
            }
        }
    }
}

window.inventoryApp = inventoryApp; 