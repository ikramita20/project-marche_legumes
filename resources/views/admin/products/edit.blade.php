@extends('layouts.app')

@section('content')
<div class="admin-product-form-container">
    <div class="form-header">
        <h1 class="form-title">
            <i class="fas fa-{{ isset($product) ? 'edit' : 'plus-circle' }}"></i>
            {{ isset($product) ? 'Modifier le Produit' : 'Ajouter un Nouveau Produit' }}
        </h1>
        <a href="{{ route('admin.products.index') }}" class="back-link">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <div class="form-card">
        <form method="POST" action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($product)) @method('PUT') @endif

            <div class="form-section">
                <h2 class="section-title">Informations de base</h2>
                <div class="form-group">
                    <label class="form-label">Nom du produit <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" 
                           value="{{ old('name', $product->name ?? '') }}" 
                           placeholder="Ex: Carottes bio" required>
                    @error('name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Description <span class="required">*</span></label>
                    <textarea name="description" class="form-control" rows="4" 
                              placeholder="Décrivez le produit en détail..." required>{{ old('description', $product->description ?? '') }}</textarea>
                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h2 class="section-title">Détails du produit</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Prix (€) <span class="required">*</span></label>
                        <div class="input-with-icon">
                            <input type="number" step="0.01" min="0" name="price" class="form-control" 
                                   value="{{ old('price', $product->price ?? '') }}" 
                                   placeholder="0,00" required>
                            <span class="input-icon">€</span>
                        </div>
                        @error('price')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Stock disponible <span class="required">*</span></label>
                        <input type="number" name="stock" min="0" class="form-control" 
                            value="{{ old('stock', $product->stock ?? '') }}" 
                            placeholder="Quantité en stock" required>
                        @error('stock')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Catégorie <span class="required">*</span></label>
                    <select name="category" class="form-control" required>
                        <option value="">Sélectionnez une catégorie</option>
                        <option value="légumes" {{ (old('category', $product->category ?? '') == 'légumes') ? 'selected' : '' }}>Légumes</option>
                        <option value="fruits" {{ (old('category', $product->category ?? '') == 'fruits') ? 'selected' : '' }}>Fruits</option>
                    </select>
                    @error('category')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-section">
                <h2 class="section-title">Image du produit</h2>
                <div class="image-upload-wrapper">
                    <div class="image-preview" id="imagePreview">
                        @if(isset($product) && $product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" alt="Image actuelle" id="previewImage">
                            <button type="button" class="remove-image-btn" id="removeImageBtn">
                                <i class="fas fa-times"></i>
                            </button>
                        @else
                            <div class="placeholder-icon">
                                <i class="fas fa-image"></i>
                                <span>Aucune image sélectionnée</span>
                            </div>
                        @endif
                    </div>
                    <label for="imageUpload" class="upload-btn">
                        <i class="fas fa-cloud-upload-alt"></i> Choisir une image
                    </label>
                    <input type="file" name="image" id="imageUpload" class="form-control" accept="image/*">
                    @error('image')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="submit-btn">
                    <i class="fas fa-save"></i> {{ isset($product) ? 'Mettre à jour' : 'Enregistrer' }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="cancel-btn">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    :root {
        --primary-color: #2c8a4a;
        --primary-light: #e6f3eb;
        --secondary-color: #3aa76d;
        --accent-color: #ff7b00;
        --danger-color: #e63946;
        --text-color: #2d3748;
        --text-light: #718096;
        --border-color: #e2e8f0;
        --light-bg: #f8fafc;
        --white: #ffffff;
        --radius: 8px;
        --shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    .admin-product-form-container {
        max-width: 800px;
        margin: 2rem auto;
        padding: 0 1.5rem;
        font-family: 'Poppins', sans-serif;
    }

    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .form-title {
        font-size: 1.75rem;
        color: var(--text-color);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-title i {
        color: var(--primary-color);
    }

    .back-link {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-light);
        text-decoration: none;
        transition: var(--transition);
    }

    .back-link:hover {
        color: var(--primary-color);
    }

    .form-card {
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        padding: 2rem;
    }

    .form-section {
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid var(--border-color);
    }

    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .section-title {
        font-size: 1.25rem;
        color: var(--primary-color);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-row {
        display: flex;
        gap: 1.5rem;
    }

    .form-row .form-group {
        flex: 1;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: var(--text-color);
    }

    .required {
        color: var(--danger-color);
    }

    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1px solid var(--border-color);
        border-radius: var(--radius);
        font-size: 1rem;
        transition: var(--transition);
    }

    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(44, 138, 74, 0.1);
        outline: none;
    }

    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }

    .input-with-icon {
        position: relative;
    }

    .input-icon {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }

    .input-with-icon .form-control {
        padding-right: 2.5rem;
    }

    .error-message {
        color: var(--danger-color);
        font-size: 0.85rem;
        margin-top: 0.5rem;
    }

    .image-upload-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .image-preview {
        width: 100%;
        height: 200px;
        border: 2px dashed var(--border-color);
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
        background-color: var(--light-bg);
    }

    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .placeholder-icon {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        color: var(--text-light);
    }

    .placeholder-icon i {
        font-size: 2.5rem;
        color: var(--border-color);
    }

    #imageUpload {
        display: none;
    }

    .upload-btn {
        background-color: var(--light-bg);
        color: var(--text-color);
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius);
        text-align: center;
        font-weight: 500;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        cursor: pointer;
        transition: var(--transition);
    }

    .upload-btn:hover {
        background-color: #e2e8f0;
    }

    .remove-image-btn {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: var(--danger-color);
        color: white;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: var(--transition);
    }

    .remove-image-btn:hover {
        background-color: #c1121f;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 2rem;
    }

    .submit-btn {
        background-color: var(--primary-color);
        color: white;
        padding: 0.75rem 2rem;
        border-radius: var(--radius);
        font-weight: 500;
        border: none;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: var(--transition);
    }

    .submit-btn:hover {
        background-color: var(--secondary-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(44, 138, 74, 0.2);
    }

    .cancel-btn {
        background-color: transparent;
        color: var(--danger-color);
        padding: 0.75rem 2rem;
        border-radius: var(--radius);
        font-weight: 500;
        border: 1px solid var(--danger-color);
        cursor: pointer;
        text-decoration: none;
        text-align: center;
        transition: var(--transition);
    }

    .cancel-btn:hover {
        background-color: var(--danger-color);
        color: white;
    }

    @media (max-width: 768px) {
        .form-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .form-row {
            flex-direction: column;
            gap: 1rem;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .submit-btn, .cancel-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const imageUpload = document.getElementById('imageUpload');
        const imagePreview = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');
        const removeImageBtn = document.getElementById('removeImageBtn');

        if (imageUpload) {
            imageUpload.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (previewImage) {
                            previewImage.src = e.target.result;
                        } else {
                            imagePreview.innerHTML = `
                                <img src="${e.target.result}" id="previewImage" alt="Prévisualisation">
                                <button type="button" class="remove-image-btn" id="removeImageBtn">
                                    <i class="fas fa-times"></i>
                                </button>
                            `;
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        if (removeImageBtn) {
            removeImageBtn.addEventListener('click', function() {
                imagePreview.innerHTML = `
                    <div class="placeholder-icon">
                        <i class="fas fa-image"></i>
                        <span>Aucune image sélectionnée</span>
                    </div>`;
                imageUpload.value = '';
                
                @if(isset($product) && $product->image)
                if (!document.getElementById('deleteImage')) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'delete_image';
                    input.value = '1';
                    input.id = 'deleteImage';
                    document.querySelector('form').appendChild(input);
                }
                @endif
            });
        }
    });
</script>
@endpush