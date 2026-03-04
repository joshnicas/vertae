

@extends('admin.posts.layouts.default')

        <!-- Main Content -->
         @section('header')
                 <h1>Create New Product</h1>
                  <a href="{{ route('admin.posts.index') }}">
                    <button class="btn-primary" id="addProductBtn">
                    <span></span> Back to Products
                </button></a><br>
             @endsection

             @section('main')

    <div class="">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Product</h2>
                <button class="close-modal" id="closeModal">&times;</button>
            </div>
            <form id="productForm" enctype="multipart/form-data" action="{{ route('admin.posts.store') }}" method="POST">
                @csrf
                
                
                <div class="form-grid">
                    <div class="form-group full-width">
                        <label for="productName">Product Name *</label>
                        <input type="text" id="productName" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="form-group full-width">
                        <label for="productDescription">Description *</label>
                        <textarea id="productDescription" name="description" rows="3" required>{{ old('description') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="productCategory">Category *</label>
                        <select id="productCategory" name="category" required>
                            <option value="">Select Category</option>
                            <option value="accessories">Accessories</option>
                            <option value="watches">Watches</option>
                            <option value="clothing">Clothing</option>
                            <option value="jewelry">Jewelry</option>
                            <option value="sunglasses">Sunglasses</option>
                            <option value="handbags">Handbags</option>
                            <option value="shoes">Shoes</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="productPrice">Price ($) *</label>
                        <input type="number" id="productPrice" name="price" min="0" step="0.01"  required value="{{ old('price') }}">
                    </div>

                    <div class="form-group">
                        <label for="productStock">Stock Quantity *</label>
                        <input type="number" id="productStock" name="stock" min="0" required value="{{ old('stock') }}">
                    </div>

                    <div class="form-group">
                        <label for="productBadge">Badge (Optional)</label>
                        <select id="productBadge" name="badge">
                            <option value="no badge">No Badge</option>
                            <option value="new">New</option>
                            <option value="sale">Sale</option>
                            <option value="exclusive">Exclusive</option>
                            <option value="limited">Limited Edition</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="productStatus">Status *</label>
                        <select id="productStatus" name="status" required>
                            <option value="active">Active</option>
                            <option value="draft">Draft</option>
                            <option value="archived">Archived</option>
                        </select> 
                    </div>

                    <div class="form-group full-width">
                        <label for="productImage">Product Image *</label>
                        <div class="file-upload-wrapper">
                            <input type="file" id="proImage" name="image" accept="image/*">
                            <div class="file-upload-area" id="fileUploadArea">
                                <p>📁 Click to upload or drag and drop</p>
                                <p class="file-hint">PNG, JPG, WEBP (Max 5MB)</p>
                            </div>
                            <div class="image-preview" id="imagePreview"></div>
                        </div>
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
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach 
            </ul>
        </div>
    @endif

             @endsection