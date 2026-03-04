<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - vertae</title>
    @vite('resources/css/admin.homepage.css')
    @vite('resources/css/vertae.master.css')
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar" style="">
            <div class="logo-section">
                <h2>vertae</h2>
                <p>Admin Panel</p>
                <div class="admin-user-info">
                   <span class="admin-icon">👤</span>
                   @auth
                    <span class="admin-name">{{ auth()->user()->name }}</span>
                     @endauth   
                </div>
            </div>
            <nav class="admin-nav">
                <a href="#" class="nav-item active" data-section="products">
                    <span class="icon">📦</span>
                    Products
                </a>
                <a href="#" class="nav-item" data-section="categories">
                    <span class="icon">🏷️</span>
                    Categories
                </a>
                <a href="#" class="nav-item" data-section="orders">
                    <span class="icon">🛒</span>
                    Orders
                </a>
                <a href="#" class="nav-item" data-section="settings">
                    <span class="icon">⚙️</span>
                    Settings
                </a>
            </nav>
            
            <div class="sidebar-footer">
                <a href="{{ route('clienthome') }}" class="nav-item" target="_blank">
                    <span class="icon">🏪</span>
                    View Store
                </a>
               
                
                <div class="logout-section">
                    <form action="{{ route('Adminlogout') }}" method="POST">
                     @csrf
                     <button type="submit" class="btn-secondary"><span class="icon">🚪</span> Logout</button>
                    </form>
                </div>
                
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="admin-header">
               @yield('header')
            </header>

            <!-- Products Section -->
            <section class="content-section" id="products-section">
                <!-- Statistics Cards -->
                @yield('main')
            </section>
        </main>
    </div>

    <!-- Add/Edit Product Modal -->
    <div class="modal" id="productModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Product</h2>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <form id="productForm" enctype="multipart/form-data">
                <input type="hidden" id="productId" name="productId">
                
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="productName">Product Name *</label>
                        <input type="text" id="productName" name="productName" required>
                    </div>

                    <div class="form-group full-width">
                        <label for="productDescription">Description *</label>
                        <textarea id="productDescription" name="productDescription" rows="3" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="productCategory">Category *</label>
                        <select id="productCategory" name="productCategory" required>
                            <option value="">Select Category</option>
                           
                            <option value="<">
                                <option value="accessories">Accessories</option>
                                <option value="watches">Watches</option>
                                <option value="clothing">Clothing</option>
                                <option value="jewelry">Jewelry</option>
                                <option value="sunglasses">Sunglasses</option>
                            </option>
                            <option value="handbags">Handbags</option>
                            <option value="shoes">Shoes</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="productPrice">Price ($) *</label>
                        <input type="number" id="productPrice" name="productPrice" min="0" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="productStock">Stock Quantity *</label>
                        <input type="number" id="productStock" name="productStock" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="productBadge">Badge (Optional)</label>
                        <select id="productBadge" name="productBadge">
                            <option value="">No Badge</option>
                            <option value="new">New</option>
                            <option value="sale">Sale</option>
                            <option value="exclusive">Exclusive</option>
                            <option value="limited">Limited Edition</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="productStatus">Status *</label>
                        <select id="productStatus" name="productStatus" required>
                            <option value="active">Active</option>
                            <option value="draft">Draft</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="productImage">Product Image *</label>
                        <div class="file-upload-wrapper">
                            <input type="file" id="productImage" name="productImage" accept="image/*">
                            <div class="file-upload-area" id="fileUploadArea">
                                <p>📁 Click to upload or drag and drop</p>
                                <p class="file-hint">PNG, JPG, WEBP (Max 5MB)</p>
                            </div>
                            <div class="image-preview" id="imagePreview"></div>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="productTags">Tags (comma separated)</label>
                        <input type="text" id="productTags" name="productTags" placeholder="luxury, designer, premium">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn-secondary" id="cancelBtn">Cancel</button>
                    <button type="submit" class="btn-primary">
                        <span id="submitBtnText">Add Product</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content small">
            <div class="modal-header">
                <h2>Confirm Delete</h2>
                <button class="close-modal" id="closeDeleteModal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this product? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-secondary" id="cancelDeleteBtn">Cancel</button>
                <button type="button" class="btn-danger" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>

</body>
</html>


