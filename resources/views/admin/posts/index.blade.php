



@extends('admin.posts.layouts.default')

        <!-- Main Content -->
        <main class="main-content">
            @section('header')
                <h1>Product Management</h1>
                 <a href="{{ route('admin.posts.create') }}">
                    <button class="btn-primary" id="addProductBtn">
                    <span>+</span> Add New Product
                </button></a><br>
                
            @endsection

            <!-- Products Section -->
            @section('main')
                <!-- Statistics Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <h3>Total Products</h3>
                        <p class="stat-number"><?php echo 0; ?></p>
                        <span class="stat-change positive">All products</span>
                    </div>
                    <div class="stat-card">
                        <h3>Active Listings</h3>
                        <p class="stat-number"><?php echo 0; ?></p>
                        <span class="stat-change"><?php echo 0; ?> drafts</span>
                    </div>
                    <div class="stat-card">
                        <h3>Low Stock</h3>
                        <p class="stat-number"><?php echo 0; ?></p>
                        <span class="stat-change warning">Needs attention</span>
                    </div>
                    <div class="stat-card">
                        <h3>Out of Stock</h3>
                        <p class="stat-number"><?php echo 0; ?></p>
                        <span class="stat-change negative">Restock needed</span>
                    </div>
                </div>

                <!-- Filters and Search -->
                <div class="table-controls">
                    <div class="search-box">
                        <input type="text" placeholder="Search products..." id="searchProducts">
                    </div>
                    <div class="filter-controls">
                        <select id="categoryFilter">
                            <option value="">All Categories</option>
                            <option value="handbags">Handbags</option>
                            <option value="shoes">Shoes</option>
                            <option value="accessories">Accessories</option>
                            <option value="watches">Watches</option>
                            <option value="clothing">Clothing</option>
                            <option value="jewelry">Jewelry</option>
                            <option value="sunglasses">Sunglasses</option>
                        </select>
                        <select id="statusFilter">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="draft">Draft</option>
                            <option value="archived">Archived</option>
                        </select>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="table-container">
                    <table class="products-table">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Badge</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody">
                            @foreach($posts as $post)
                            <tr>    
                            <td><input type="checkbox" class="product-checkbox" data-id="{{ $post->id }}"></td>
                          <td><img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->name }}" class="product-thumbnail"></td>
                          <td>{{ $post->name }}</td>
                          <td>{{ $post->category }}</td>
                          <td>{{ $post->price }}<span>  TZS</span></td>
                          <td>{{ $post->stock }}</td>
                         <td><span class="status-badge {{ $post->status }}">{{ ucfirst($post->status) }}</span></td>
                         <td>{{ $post->badge ?? '-' }}</td>
                         <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.posts.edit', $post->id) }}"><button class="btn-icon edit-btn" onclick="editProduct({{ $post->id }})" title="Edit">✏️</button></a>
                            <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                              @csrf
                              @method('DELETE')
                                
                                <button type="submit" class="btn-icon delete-btn" onclick="return confirm('Are you sure you want to delete this post?')" title="Delete">🗑️</button>
                            </form>
                         
                       </div>
                        </td>
                            </tr>
                            @endforeach
 
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination">
                    <button class="page-btn" disabled>Previous</button>
                    <span class="page-info">Page 1 of 1</span>
                    <button class="page-btn" disabled>Next</button>
                </div>
            @endsection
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


