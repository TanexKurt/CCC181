<x-app-layout>
    <div style="min-height: calc(100vh - 4.5rem); display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 2.5rem 1.5rem;">
        
        <div style="width: 100%; max-width: 36rem; background: rgba(14, 19, 39, 0.7); border: 1px solid rgba(255, 255, 255, 0.08); backdrop-filter: blur(16px); border-radius: 1.25rem; padding: 2rem; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.75rem;">
                <h2 style="color: #f1f5f9; font-size: 1.35rem; font-weight: 700; margin: 0;">Edit Product</h2>
                <a href="{{ route('product.index') }}" style="color: #94a3b8; font-size: 0.85rem; text-decoration: none; display: flex; align-items: center; gap: 0.35rem;"
                   onmouseover="this.style.color='#f1f5f9';" onmouseout="this.style.color='#94a3b8';">
                    ← Back to Products
                </a>
            </div>

            @if($errors->any())
                <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5; padding: 0.75rem 1rem; border-radius: 0.625rem; margin-bottom: 1.25rem; font-size: 0.85rem;">
                    <ul style="margin: 0; padding-left: 1.2rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('product.update', $product->id) }}" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 1.25rem;">
                @csrf
                @method('PUT')
                
                <div>
                    <label style="display: block; color: #cbd5e1; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.4rem;">Product Name</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}"
                           style="width: 100%; background: #0a0e1c; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 0.625rem; padding: 0.65rem 1rem; color: #f1f5f9; font-size: 0.875rem; outline: none;"
                           onfocus="this.style.borderColor='#818cf8';" onblur="this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                    @error('name') <p style="color: #f87171; font-size: 0.75rem; margin-top: 0.3rem;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label style="display: block; color: #cbd5e1; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.4rem;">Description</label>
                    <textarea name="description" rows="3"
                              style="width: 100%; background: #0a0e1c; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 0.625rem; padding: 0.65rem 1rem; color: #f1f5f9; font-size: 0.875rem; outline: none; resize: vertical;"
                              onfocus="this.style.borderColor='#818cf8';" onblur="this.style.borderColor='rgba(255, 255, 255, 0.1)';">{{ old('description', $product->description) }}</textarea>
                    @error('description') <p style="color: #f87171; font-size: 0.75rem; margin-top: 0.3rem;">{{ $message }}</p> @enderror
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="display: block; color: #cbd5e1; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.4rem;">Price (₱)</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                               style="width: 100%; background: #0a0e1c; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 0.625rem; padding: 0.65rem 1rem; color: #f1f5f9; font-size: 0.875rem; outline: none;"
                               onfocus="this.style.borderColor='#818cf8';" onblur="this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                        @error('price') <p style="color: #f87171; font-size: 0.75rem; margin-top: 0.3rem;">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label style="display: block; color: #cbd5e1; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.4rem;">Stock</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                               style="width: 100%; background: #0a0e1c; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 0.625rem; padding: 0.65rem 1rem; color: #f1f5f9; font-size: 0.875rem; outline: none;"
                               onfocus="this.style.borderColor='#818cf8';" onblur="this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                        @error('stock') <p style="color: #f87171; font-size: 0.75rem; margin-top: 0.3rem;">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label style="display: block; color: #cbd5e1; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.5rem;">Current Product Image</label>
                    @if($product->image)
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem; background: rgba(10, 14, 28, 0.6); padding: 0.75rem; border-radius: 0.75rem; border: 1px solid rgba(255, 255, 255, 0.08);">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Current Image" style="width: 64px; height: 64px; object-fit: cover; border-radius: 0.5rem; border: 1px solid rgba(255, 255, 255, 0.15);">
                            <div>
                                <p style="color: #e2e8f0; font-size: 0.8rem; font-weight: 500; margin: 0 0 0.2rem 0;">Uploaded image active</p>
                                <p style="color: #64748b; font-size: 0.725rem; margin: 0;">Upload a new image below if you want to replace it</p>
                            </div>
                        </div>
                    @else
                        <p style="color: #64748b; font-style: italic; font-size: 0.8rem; margin: 0 0 0.75rem 0;">No image currently uploaded.</p>
                    @endif
                    
                    <label style="display: block; color: #cbd5e1; font-size: 0.85rem; font-weight: 500; margin-bottom: 0.4rem;">Upload New Image (Replaces current)</label>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                           style="width: 100%; background: #0a0e1c; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 0.625rem; padding: 0.6rem 1rem; color: #94a3b8; font-size: 0.85rem; outline: none;">
                    <p style="color: #64748b; font-size: 0.75rem; margin-top: 0.3rem;">Accepted formats: JPEG, PNG, WebP (Max: 2MB)</p>
                    @error('image') <p style="color: #f87171; font-size: 0.75rem; margin-top: 0.3rem;">{{ $message }}</p> @enderror
                </div>

                <div style="display: flex; gap: 0.75rem; margin-top: 0.5rem;">
                    <button type="submit" 
                            style="flex: 1; background: linear-gradient(135deg, #f59e0b, #d97706); color: white; font-weight: 600; font-size: 0.875rem; padding: 0.75rem; border-radius: 0.625rem; border: none; cursor: pointer; box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3); transition: all 0.2s;"
                            onmouseover="this.style.opacity='0.9';" onmouseout="this.style.opacity='1';">
                        Update Product
                    </button>
                    <a href="{{ route('product.index') }}" 
                       style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); color: #cbd5e1; font-weight: 500; font-size: 0.875rem; padding: 0.75rem 1.25rem; border-radius: 0.625rem; text-decoration: none; text-align: center; transition: all 0.2s;"
                       onmouseover="this.style.background='rgba(255, 255, 255, 0.1)';" onmouseout="this.style.background='rgba(255, 255, 255, 0.05)';">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
