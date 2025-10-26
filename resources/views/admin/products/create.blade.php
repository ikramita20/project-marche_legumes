@extends('layouts.app')

@section('content')
<div class="admin-container">
    <div class="admin-header">
        <div>
            <h1 class="admin-title">{{ isset($product) ? 'Modifier le produit' : 'Ajouter un nouveau produit' }}</h1>
            <p class="admin-subtitle">{{ isset($product) ? 'Mettez à jour les informations du produit' : 'Remplissez les détails du nouveau produit' }}</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Retour à la liste
        </a>
    </div>

    <div class="admin-card">
        <form method="POST" action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
            @csrf
            @if(isset($product)) @method('PUT') @endif

            <div class="form-grid">
                <div class="form-column">
                    <div class="form-group">
                        <label class="form-label">Nom du produit <span class="required">*</span></label>
                        <input type="text" name="name" class="form-control" 
                               value="{{ old('name', $product->name ?? '') }}" 
                               placeholder="Ex: Carottes bio" required>
                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description <span class="required">*</span></label>
                        <textarea name="description" class="form-control" rows="5" 
                                  placeholder="Décrivez le produit en détail..." required>{{ old('description', $product->description ?? '') }}</textarea>
                        @error('description')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Prix (€) <span class="required">*</span></label>
                        <div class="input-with-symbol">
                            <input type="number" step="0.01" min="0" name="price" class="form-control" 
                                   value="{{ old('price', $product->price ?? '') }}" 
                                   placeholder="0,00" required>
                            <span class="input-symbol">€</span>
                        </div>
                        @error('price')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-column">
                    <div class="form-group">
                        <label class="form-label">Image du produit</label>
                        <div class="image-upload-container">
                            <div class="image-preview" id="imagePreview">
                                @if(isset($product) && $product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" alt="Prévisualisation" id="previewImage">
                                    <button type="button" class="btn-remove-image" id="removeImage">
                                        <i class="fas fa-times"></i>
                                    </button>
                                @else
                                    <div class="image-placeholder">
                                        <i class="fas fa-camera"></i>
                                        <span>Aucune image sélectionnée</span>
                                    </div>
                                @endif
                            </div>
                            <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
                            <label for="imageInput" class="btn-upload">
                                <i class="fas fa-cloud-upload-alt"></i> Choisir une image
                            </label>
                            @error('image')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Catégorie</label>
                        <select name="category" class="form-control">
                            <option value="">Sélectionnez une catégorie</option>
                            <option value="légumes" {{ old('category', $product->category ?? '') == 'légumes' ? 'selected' : '' }}>Légumes</option>
                            <option value="fruits" {{ old('category', $product->category ?? '') == 'fruits' ? 'selected' : '' }}>Fruits</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Stock disponible</label>
                        <input type="number" name="stock" min="0" class="form-control" 
                               value="{{ old('stock', $product->stock ?? 0) }}" 
                               placeholder="Quantité en stock">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> {{ isset($product) ? 'Mettre à jour' : 'Enregistrer' }}
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn-cancel">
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
        --danger-light: #fce8ea;
        --text-color: #2d3748;
        --text-light: #718096;
        --border-color: #e2e8f0;
        --light-bg: #f8fafc;
        --white: #ffffff;
        --radius: 10px;
        --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .admin-container {
        font-family: 'Poppins', sans-serif;
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1.5rem;
    }

    .admin-title {
        font-weight: 600;
        font-size: 1.75rem;
        color: var(--text-color);
        margin: 0;
        line-height: 1.3;
    }

    .admin-subtitle {
        color: var(--text-light);
        font-size: 0.95rem;
        margin: 0.25rem 0 0;
    }

    .btn-back {
        background-color: var(--light-bg);
        color: var(--text-color);
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius);
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        transition: var(--transition);
        border: none;
        cursor: pointer;
        font-size: 0.95rem;
        gap: 0.5rem;
    }

    .btn-back:hover {
        background-color: #e2e8f0;
    }

    .admin-card {
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        padding: 2rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    @media (max-width: 992px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-weight: 500;
        margin-bottom: 0.5rem;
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
        font-family: inherit;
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

    .input-with-symbol {
        position: relative;
    }

    .input-symbol {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
    }

    .input-with-symbol .form-control {
        padding-right: 2.5rem;
    }

    .form-error {
        color: var(--danger-color);
        font-size: 0.85rem;
        margin-top: 0.5rem;
    }

    .image-upload-container {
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

    .image-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--text-light);
        gap: 0.5rem;
    }

    .image-placeholder i {
        font-size: 2rem;
        color: var(--border-color);
    }

    #imageInput {
        display: none;
    }

    .btn-upload {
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

    .btn-upload:hover {
        background-color: #e2e8f0;
    }

    .btn-remove-image {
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

    .btn-remove-image:hover {
        background-color: #c1121f;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border-color);
    }

    .btn-submit {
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

    .btn-submit:hover {
        background-color: var(--secondary-color);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(44, 138, 74, 0.2);
    }

    .btn-cancel {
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

    .btn-cancel:hover {
        background-color: var(--danger-light);
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const imageInput = document.getElementById('imageInput');
        const imagePreview = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');
        const removeImage = document.getElementById('removeImage');

        if (imageInput) {
            imageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        if (previewImage) {
                            previewImage.src = e.target.result;
                        } else {
                            imagePreview.innerHTML = `<img src="${e.target.result}" id="previewImage" alt="Prévisualisation">
                            <button type="button" class="btn-remove-image" id="removeImage">
                                <i class="fas fa-times"></i>
                            </button>`;
                        }
                    }
                    reader.readAsDataURL(file);
                }
            });
        }

        if (removeImage) {
            removeImage.addEventListener('click', function() {
                imagePreview.innerHTML = `
                    <div class="image-placeholder">
                        <i class="fas fa-camera"></i>
                        <span>Aucune image sélectionnée</span>
                    </div>`;
                imageInput.value = '';
                
                // Pour les modifications, ajouter un champ caché pour supprimer l'image existante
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