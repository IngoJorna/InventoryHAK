<x-app-layout>
    <div class="py-8 bg-app-dark min-h-screen" x-data="inventoryApp()" x-init="init()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Search and Filters -->
            <div class="bg-app-gray rounded-lg shadow-xl p-4 md:p-6 mb-8 transform transition-all duration-300 hover:shadow-2xl">
                <div class="space-y-4">
                    <!-- Search Bar -->
                    <div class="relative">
                        <input type="text" 
                               x-model="searchTerm"
                               @input.debounce.300ms="filterItems()"
                               placeholder="Search items by name or description..."
                               class="w-full bg-app-gray-light border-app-gray-border text-app-text placeholder-app-text-muted rounded-lg px-4 py-3 pl-10 focus:outline-none focus:ring-2 focus:ring-app-accent focus:border-transparent transition-all duration-200">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-app-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Filter Row -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <select x-model="filters.category" @change="filterItems()" class="bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                            <option value="">All Categories</option>
                            <template x-for="category in settings.categories" :key="category">
                                <option :value="category" x-text="category"></option>
                            </template>
                        </select>
                        
                        <select x-model="filters.type" @change="filterItems()" class="bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                            <option value="">All Types</option>
                            <template x-for="type in settings.types" :key="type">
                                <option :value="type" x-text="type"></option>
                            </template>
                        </select>
                        
                        <select x-model="filters.location" @change="filterItems()" class="bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                            <option value="">All Locations</option>
                            <template x-for="location in settings.locations" :key="location">
                                <option :value="location" x-text="location"></option>
                            </template>
                        </select>
                        
                        <button @click="showCreateModal = true" class="bg-app-accent hover:bg-app-accent-dark text-app-dark font-medium py-2 px-4 rounded-lg transition-all duration-200 transform hover:scale-105">
                            + Add Item
                        </button>
                    </div>
                </div>
            </div>

            <!-- Items Grid -->
            <div x-show="filteredItems.length > 0" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                <template x-for="item in filteredItems" :key="item.id">
                    <div class="bg-app-gray rounded-lg shadow-xl overflow-hidden hover:shadow-2xl transition-all duration-300 hover:-translate-y-1 cursor-pointer"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         @click="viewItem(item)">
                        <!-- Image Container -->
                        <div class="aspect-w-16 aspect-h-12 bg-app-gray-light relative group">
                            <template x-if="item.picture">
                                <img :src="item.picture.startsWith('http') ? item.picture : '/storage/' + item.picture" 
                                     :alt="item.name"
                                     class="w-full h-48 object-cover">
                            </template>
                            <template x-if="!item.picture">
                                <div class="w-full h-48 flex items-center justify-center">
                                    <svg class="w-16 h-16 text-app-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                            </template>
                        </div>
                        
                        <!-- Card Content -->
                        <div class="p-4 md:p-6">
                            <!-- Item Name -->
                            <h3 class="text-lg font-semibold text-app-text mb-3 line-clamp-2" x-text="item.name"></h3>
                            
                            <!-- Tags Row -->
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-app-gray-border text-app-text transition-all duration-200 hover:bg-app-accent hover:text-app-dark" x-text="item.category"></span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-app-gray-border text-app-text transition-all duration-200 hover:bg-app-accent hover:text-app-dark" x-text="item.type"></span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-app-gray-border text-app-text transition-all duration-200 hover:bg-app-accent hover:text-app-dark" x-text="item.location"></span>
                            </div>
                            
                            <!-- Amount -->
                            <div class="flex items-center justify-between mb-3">
                                <span class="text-app-text-muted text-sm">Amount:</span>
                                <span class="text-app-accent font-semibold" x-text="item.amount"></span>
                            </div>
                            
                            <!-- Description -->
                            <div class="mb-3">
                                <span class="text-app-text-muted text-sm">Description:</span>
                                <p class="text-app-text-muted text-sm mt-1 h-12 overflow-hidden leading-4" x-text="item.description || '-'"></p>
                            </div>
                            
                            <!-- Linked Items -->
                            <div class="mb-4">
                                <p class="text-app-text-muted text-xs mb-2">Linked Items:</p>
                                <template x-if="item.linked_items && item.linked_items.length > 0">
                                    <div class="flex flex-wrap gap-1">
                                        <template x-for="(linkedItem, index) in item.linked_items.slice(0, 3)" :key="index">
                                            <span class="inline-block bg-app-gray-border text-app-text text-xs px-2 py-1 rounded transition-all duration-200 hover:bg-app-accent hover:text-app-dark cursor-pointer" x-text="linkedItem.name" @click.stop="openLinkedItem(linkedItem)"></span>
                                        </template>
                                        <template x-if="item.linked_items.length > 3">
                                            <span class="inline-block bg-app-accent text-app-dark text-xs px-2 py-1 rounded" x-text="'+' + (item.linked_items.length - 3) + ' more'"></span>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="!item.linked_items || item.linked_items.length === 0">
                                    <span class="text-app-text-muted text-xs">-</span>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            
            <!-- Empty State -->
            <div x-show="filteredItems.length === 0" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="bg-app-gray rounded-lg shadow-xl p-8 md:p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-app-text-muted mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <h3 class="text-lg font-medium text-app-text mb-2">No items found</h3>
                <p class="text-app-text-muted">Try adjusting your search or filter criteria.</p>
            </div>
        </div>

        <!-- Create Modal -->
        <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showCreateModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0" 
                     x-transition:enter-end="opacity-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100" 
                     x-transition:leave-end="opacity-0" 
                     class="fixed inset-0 transition-opacity" 
                     @click="showCreateModal = false">
                    <div class="absolute inset-0 bg-black opacity-75"></div>
                </div>

                <div x-show="showCreateModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="inline-block align-bottom bg-app-gray rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full mx-4">
                    <div class="bg-app-gray px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-app-text mb-4">Add New Item</h3>
                        <form @submit.prevent="createItem()" enctype="multipart/form-data">
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-app-text mb-1">Name</label>
                                    <input type="text" x-model="newItem.name" required class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-app-text mb-1">Image</label>
                                    <input type="file" 
                                           @change="handleImageUpload($event, 'new')" 
                                           accept="image/*"
                                           class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                    <template x-if="newItem.imagePreview">
                                        <div class="mt-2">
                                            <img :src="newItem.imagePreview" alt="Preview" class="h-20 w-20 object-cover rounded-lg">
                                        </div>
                                    </template>
                                </div>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-app-text mb-1">Category</label>
                                        <select x-model="newItem.category" required class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                            <option value="">Select...</option>
                                            <template x-for="category in settings.categories" :key="category">
                                                <option :value="category" x-text="category"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-app-text mb-1">Type</label>
                                        <select x-model="newItem.type" required class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                            <option value="">Select...</option>
                                            <template x-for="type in settings.types" :key="type">
                                                <option :value="type" x-text="type"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-app-text mb-1">Location</label>
                                        <select x-model="newItem.location" required class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                            <option value="">Select...</option>
                                            <template x-for="location in settings.locations" :key="location">
                                                <option :value="location" x-text="location"></option>
                                            </template>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-app-text mb-1">Amount</label>
                                    <input type="number" x-model="newItem.amount" min="1" required class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-app-text mb-1">Description</label>
                                    <textarea x-model="newItem.description" rows="3" class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200"></textarea>
                                </div>
                                
                                <!-- Linked Items -->
                                <div>
                                    <label class="block text-sm font-medium text-app-text mb-1">Linked Items</label>
                                    <div class="space-y-2">
                                        <template x-if="newItem.linkedItemIds.length === 0">
                                            <p class="text-app-text-muted text-sm">No linked items</p>
                                        </template>
                                        <template x-for="(itemId, index) in newItem.linkedItemIds" :key="index">
                                            <div class="flex items-center space-x-2">
                                                <select :value="itemId" @change="newItem.linkedItemIds[index] = $event.target.value" class="flex-1 bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                                    <option value="">Select item...</option>
                                                    <template x-for="item in items.filter(i => i.id != editingItem.id)" :key="item.id">
                                                        <option :value="item.id" x-text="item.name"></option>
                                                    </template>
                                                </select>
                                                <button type="button" @click="newItem.linkedItemIds.splice(index, 1)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded transition-all duration-200">
                                                    Remove
                                                </button>
                                            </div>
                                        </template>
                                        <button type="button" @click="newItem.linkedItemIds.push('')" class="bg-app-accent hover:bg-app-accent-dark text-app-dark px-3 py-1 rounded text-sm transition-all duration-200">
                                            + Add Linked Item
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                                <button type="button" @click="showCreateModal = false" class="bg-app-gray-border hover:bg-app-gray-light text-app-text font-medium py-2 px-4 rounded-lg transition-all duration-200">
                                    Cancel
                                </button>
                                <button type="submit" class="bg-app-accent hover:bg-app-accent-dark text-app-dark font-medium py-2 px-4 rounded-lg transition-all duration-200 transform hover:scale-105">
                                    Create Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showEditModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0" 
                     x-transition:enter-end="opacity-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100" 
                     x-transition:leave-end="opacity-0" 
                     class="fixed inset-0 transition-opacity" 
                     @click="showEditModal = false">
                    <div class="absolute inset-0 bg-black opacity-75"></div>
                </div>

                <div x-show="showEditModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="inline-block align-bottom bg-app-gray rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full mx-4">
                    <div class="bg-app-gray px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-app-text mb-4">Edit Item</h3>
                        <form @submit.prevent="updateItem()" enctype="multipart/form-data">
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-app-text mb-1">Name</label>
                                    <input type="text" x-model="editingItem.name" required class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-app-text mb-1">Image</label>
                                    <input type="file" 
                                           @change="handleImageUpload($event, 'edit')" 
                                           accept="image/*"
                                           class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                    <template x-if="editingItem.imagePreview || editingItem.picture">
                                        <div class="mt-2">
                                            <img :src="editingItem.imagePreview || (editingItem.picture?.startsWith('http') ? editingItem.picture : '/storage/' + editingItem.picture)" alt="Preview" class="h-20 w-20 object-cover rounded-lg">
                                        </div>
                                    </template>
                                </div>
                                
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-app-text mb-1">Category</label>
                                        <select x-model="editingItem.category" required class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                            <template x-for="category in settings.categories" :key="category">
                                                <option :value="category" x-text="category"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-app-text mb-1">Type</label>
                                        <select x-model="editingItem.type" required class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                            <template x-for="type in settings.types" :key="type">
                                                <option :value="type" x-text="type"></option>
                                            </template>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-app-text mb-1">Location</label>
                                        <select x-model="editingItem.location" required class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                            <template x-for="location in settings.locations" :key="location">
                                                <option :value="location" x-text="location"></option>
                                            </template>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-app-text mb-1">Amount</label>
                                    <input type="number" x-model="editingItem.amount" min="1" required class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-app-text mb-1">Description</label>
                                    <textarea x-model="editingItem.description" rows="3" class="w-full bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200"></textarea>
                                </div>
                                
                                <!-- Linked Items -->
                                <div>
                                    <label class="block text-sm font-medium text-app-text mb-1">Linked Items</label>
                                    <div class="space-y-2">
                                        <template x-if="editingItem.linkedItemIds.length === 0">
                                            <p class="text-app-text-muted text-sm">No linked items</p>
                                        </template>
                                        <template x-for="(itemId, index) in editingItem.linkedItemIds" :key="index">
                                            <div class="flex items-center space-x-2">
                                                <select :value="itemId" @change="editingItem.linkedItemIds[index] = $event.target.value" class="flex-1 bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                                    <option value="">Select item...</option>
                                                    <template x-for="item in items.filter(i => i.id != editingItem.id)" :key="item.id">
                                                        <option :value="item.id" x-text="item.name"></option>
                                                    </template>
                                                </select>
                                                <button type="button" @click="editingItem.linkedItemIds.splice(index, 1)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded transition-all duration-200">
                                                    Remove
                                                </button>
                                            </div>
                                        </template>
                                        <button type="button" @click="editingItem.linkedItemIds.push('')" class="bg-app-accent hover:bg-app-accent-dark text-app-dark px-3 py-1 rounded text-sm transition-all duration-200">
                                            + Add Linked Item
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-6 flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                                <button type="button" @click="showEditModal = false" class="bg-app-gray-border hover:bg-app-gray-light text-app-text font-medium py-2 px-4 rounded-lg transition-all duration-200">
                                    Cancel
                                </button>
                                <button type="submit" class="bg-app-accent hover:bg-app-accent-dark text-app-dark font-medium py-2 px-4 rounded-lg transition-all duration-200 transform hover:scale-105">
                                    Update Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings Modal -->
        <div x-show="showSettingsModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="showSettingsModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0" 
                     x-transition:enter-end="opacity-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100" 
                     x-transition:leave-end="opacity-0" 
                     class="fixed inset-0 transition-opacity" 
                     @click="showSettingsModal = false">
                    <div class="absolute inset-0 bg-black opacity-75"></div>
                </div>

                <div x-show="showSettingsModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" 
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" 
                     class="inline-block align-bottom bg-app-gray rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full mx-4">
                    <div class="bg-app-gray px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-app-text mb-6">Settings</h3>
                        
                        <div class="space-y-6">
                            <!-- Categories -->
                            <div>
                                <h4 class="text-md font-medium text-app-text mb-3">Categories</h4>
                                <div class="space-y-2">
                                    <template x-for="(category, index) in settings.categories" :key="index">
                                        <div class="flex items-center space-x-2">
                                            <input type="text" :value="category" @change="settings.categories[index] = $event.target.value" class="flex-1 bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                            <button type="button" @click="removeCategory(index)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded transition-all duration-200">
                                                Remove
                                            </button>
                                        </div>
                                    </template>
                                    <button type="button" @click="addCategory()" class="bg-app-accent hover:bg-app-accent-dark text-app-dark px-3 py-1 rounded text-sm transition-all duration-200">
                                        + Add Category
                                    </button>
                                </div>
                            </div>

                            <!-- Types -->
                            <div>
                                <h4 class="text-md font-medium text-app-text mb-3">Types</h4>
                                <div class="space-y-2">
                                    <template x-for="(type, index) in settings.types" :key="index">
                                        <div class="flex items-center space-x-2">
                                            <input type="text" :value="type" @change="settings.types[index] = $event.target.value" class="flex-1 bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                            <button type="button" @click="removeType(index)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded transition-all duration-200">
                                                Remove
                                            </button>
                                        </div>
                                    </template>
                                    <button type="button" @click="addType()" class="bg-app-accent hover:bg-app-accent-dark text-app-dark px-3 py-1 rounded text-sm transition-all duration-200">
                                        + Add Type
                                    </button>
                                </div>
                            </div>

                            <!-- Locations -->
                            <div>
                                <h4 class="text-md font-medium text-app-text mb-3">Locations</h4>
                                <div class="space-y-2">
                                    <template x-for="(location, index) in settings.locations" :key="index">
                                        <div class="flex items-center space-x-2">
                                            <input type="text" :value="location" @change="settings.locations[index] = $event.target.value" class="flex-1 bg-app-gray-light border-app-gray-border text-app-text rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-app-accent transition-all duration-200">
                                            <button type="button" @click="removeLocation(index)" class="bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded transition-all duration-200">
                                                Remove
                                            </button>
                                        </div>
                                    </template>
                                    <button type="button" @click="addLocation()" class="bg-app-accent hover:bg-app-accent-dark text-app-dark px-3 py-1 rounded text-sm transition-all duration-200">
                                        + Add Location
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                            <button type="button" @click="showSettingsModal = false" class="bg-app-gray-border hover:bg-app-gray-light text-app-text font-medium py-2 px-4 rounded-lg transition-all duration-200">
                                Cancel
                            </button>
                            <button type="button" @click="saveSettings()" class="bg-app-accent hover:bg-app-accent-dark text-app-dark font-medium py-2 px-4 rounded-lg transition-all duration-200 transform hover:scale-105">
                                Save Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Modal -->
        <div x-show="showDetailModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div x-show="showDetailModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0" 
                     x-transition:enter-end="opacity-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100" 
                     x-transition:leave-end="opacity-0" 
                     class="fixed inset-0 transition-opacity" 
                     @click="showDetailModal = false">
                    <div class="absolute inset-0 bg-black opacity-75"></div>
                </div>

                <div x-show="showDetailModal" 
                     x-transition:enter="ease-out duration-300" 
                     x-transition:enter-start="opacity-0 scale-95" 
                     x-transition:enter-end="opacity-100 scale-100" 
                     x-transition:leave="ease-in duration-200" 
                     x-transition:leave-start="opacity-100 scale-100" 
                     x-transition:leave-end="opacity-0 scale-95" 
                     class="bg-app-gray rounded-lg text-left overflow-hidden shadow-xl transform transition-all max-w-3xl w-full">
                    <div class="bg-app-gray px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="flex justify-between items-start mb-6">
                            <h3 class="text-xl leading-6 font-semibold text-app-text" x-text="viewingItem.name"></h3>
                            <button @click="showDetailModal = false" class="text-app-text-muted hover:text-app-text transition-colors duration-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Image -->
                            <div class="aspect-w-16 aspect-h-12 bg-app-gray-light rounded-lg overflow-hidden">
                                <template x-if="viewingItem.picture">
                                    <img :src="viewingItem.picture?.startsWith('http') ? viewingItem.picture : '/storage/' + viewingItem.picture" 
                                         :alt="viewingItem.name"
                                         class="w-full h-64 object-cover">
                                </template>
                                <template x-if="!viewingItem.picture">
                                    <div class="w-full h-64 flex items-center justify-center">
                                        <svg class="w-20 h-20 text-app-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                </template>
                            </div>
                            
                            <!-- Details -->
                            <div class="space-y-4">
                                <!-- Tags -->
                                <div>
                                    <p class="text-app-text-muted text-sm mb-2">Categories:</p>
                                    <div class="flex flex-wrap gap-2">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-app-gray-border text-app-text" x-text="viewingItem.category"></span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-app-gray-border text-app-text" x-text="viewingItem.type"></span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-app-gray-border text-app-text" x-text="viewingItem.location"></span>
                                    </div>
                                </div>
                                
                                <!-- Amount -->
                                <div>
                                    <p class="text-app-text-muted text-sm">Amount:</p>
                                    <p class="text-app-accent font-semibold text-lg" x-text="viewingItem.amount"></p>
                                </div>
                                
                                <!-- Description -->
                                <div>
                                    <p class="text-app-text-muted text-sm mb-2">Description:</p>
                                    <p class="text-app-text" x-text="viewingItem.description || 'No description available'"></p>
                                </div>
                                
                                <!-- Linked Items -->
                                <div>
                                    <p class="text-app-text-muted text-sm mb-2">Linked Items:</p>
                                    <template x-if="viewingItem.linked_items && viewingItem.linked_items.length > 0">
                                        <div class="flex flex-wrap gap-2">
                                            <template x-for="linkedItem in viewingItem.linked_items" :key="linkedItem.id">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-app-accent text-app-dark cursor-pointer hover:bg-app-accent-dark transition-colors duration-200" 
                                                      x-text="linkedItem.name" 
                                                      @click="openLinkedItem(linkedItem)"></span>
                                            </template>
                                        </div>
                                    </template>
                                    <template x-if="!viewingItem.linked_items || viewingItem.linked_items.length === 0">
                                        <p class="text-app-text-muted text-sm">No linked items</p>
                                    </template>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="mt-8 flex justify-end space-x-3">
                            <button @click="deleteItem(viewingItem)" class="p-2 text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-lg transition-all duration-200" title="Delete Item">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                            <button @click="editItem(viewingItem); showDetailModal = false" class="p-2 text-app-accent hover:text-app-accent-dark hover:bg-app-accent/10 rounded-lg transition-all duration-200" title="Edit Item">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.inventoryData = @json($items->items());
    </script>
</x-app-layout> 