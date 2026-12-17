<x-app-layout>
    <div style="min-height: calc(100vh - 4.5rem); display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 3rem 1.5rem;">
        
        <div style="width: 100%; max-width: 72rem; background: rgba(14, 19, 39, 0.7); border: 1px solid rgba(255, 255, 255, 0.08); backdrop-filter: blur(16px); border-radius: 1.25rem; padding: 2rem; box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);">
            
            <!-- Header Section -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.75rem; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h2 style="color: #f1f5f9; font-size: 1.5rem; font-weight: 700; letter-spacing: -0.02em; margin: 0 0 0.25rem 0;">
                        Inventory Management
                    </h2>
                    <p style="color: #64748b; font-size: 0.875rem; margin: 0;">
                        Manage your products, pricing, stock levels, and media
                    </p>
                </div>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('product.create') }}" 
                       style="display: inline-flex; align-items: center; gap: 0.5rem; background: linear-gradient(135deg, #10b981, #059669); color: white; font-weight: 600; font-size: 0.875rem; padding: 0.65rem 1.25rem; border-radius: 0.625rem; text-decoration: none; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.35); transition: all 0.2s;"
                       onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 20px rgba(16, 185, 129, 0.45)';"
                       onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 15px rgba(16, 185, 129, 0.35)';">
                        <span style="font-size: 1.1rem; line-height: 1;">+</span> Add New Product
                    </a>
                @endif
            </div>

            <!-- Success Alert Message -->
            @if(session('success'))
                <div style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); color: #6ee7b7; padding: 0.85rem 1.25rem; border-radius: 0.625rem; margin-bottom: 1.5rem; font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>✓</span> {{ session('success') }}
                </div>
            @endif

            <!-- Error Alert Message -->
            @if(session('error'))
                <div style="background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); color: #fca5a5; padding: 0.85rem 1.25rem; border-radius: 0.625rem; margin-bottom: 1.5rem; font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
                    <span>✕</span> {{ session('error') }}
                </div>
            @endif

            <!-- Search and Filter Bar -->
            <form action="{{ route('product.index') }}" method="GET" style="display: flex; gap: 0.75rem; margin-bottom: 1.75rem; align-items: center; flex-wrap: wrap;">
                <div style="position: relative; flex: 1; max-width: 24rem;">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Search product name..." 
                           style="width: 100%; background: #0a0e1c; border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 0.625rem; padding: 0.65rem 1rem; color: #f1f5f9; font-size: 0.875rem; outline: none; transition: border-color 0.2s;"
                           onfocus="this.style.borderColor='#818cf8';"
                           onblur="this.style.borderColor='rgba(255, 255, 255, 0.1)';">
                </div>
                <button type="submit" 
                        style="background: linear-gradient(135deg, #6366f1, #4f46e5); color: white; font-weight: 600; font-size: 0.875rem; padding: 0.65rem 1.25rem; border-radius: 0.625rem; border: none; cursor: pointer; box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); transition: all 0.2s;"
                        onmouseover="this.style.opacity='0.9';"
                        onmouseout="this.style.opacity='1';">
                    Search
                </button>
                <a href="{{ route('product.index') }}" 
                   style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); color: #94a3b8; font-weight: 500; font-size: 0.875rem; padding: 0.65rem 1rem; border-radius: 0.625rem; text-decoration: none; transition: all 0.2s;"
                   onmouseover="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.color='#f1f5f9';"
                   onmouseout="this.style.background='rgba(255, 255, 255, 0.05)'; this.style.color='#94a3b8';">
                    Clear
                </a>
            </form>

            <!-- Table Container -->
            <div style="overflow-x: auto; border: 1px solid rgba(255, 255, 255, 0.06); border-radius: 0.75rem; background: rgba(10, 14, 28, 0.5);">
                <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.875rem;">
                    <thead>
                        <tr style="background: rgba(255, 255, 255, 0.03); border-bottom: 1px solid rgba(255, 255, 255, 0.08);">
                            <th style="padding: 0.85rem 1rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; width: 100px;">Image</th>
                            <th style="padding: 0.85rem 1rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">Product Name</th>
                            <th style="padding: 0.85rem 1rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">Price</th>
                            <th style="padding: 0.85rem 1rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em;">Stock</th>
                            <th style="padding: 0.85rem 1rem; color: #94a3b8; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; text-align: right; width: 180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04); transition: background-color 0.15s;"
                                onmouseover="this.style.backgroundColor='rgba(255, 255, 255, 0.02)';"
                                onmouseout="this.style.backgroundColor='transparent';">
                                <td style="padding: 0.85rem 1rem; vertical-align: middle;">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             alt="{{ $product->name }}" 
                                             style="width: 56px; height: 56px; object-fit: cover; border-radius: 0.5rem; border: 1px solid rgba(255, 255, 255, 0.1); background: #070b19;">
                                    @else
                                        <div style="width: 56px; height: 56px; border-radius: 0.5rem; background: rgba(255, 255, 255, 0.03); border: 1px dashed rgba(255, 255, 255, 0.1); display: flex; align-items: center; justify-content: center; color: #475569; font-size: 0.7rem;">
                                            No img
                                        </div>
                                    @endif
                                </td>
                                <td style="padding: 0.85rem 1rem; color: #f1f5f9; font-weight: 500; vertical-align: middle;">
                                    <div>{{ $product->name }}</div>
                                    @if($product->description)
                                        <div style="color: #64748b; font-size: 0.775rem; margin-top: 0.2rem; max-width: 28rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                            {{ $product->description }}
                                        </div>
                                    @endif
                                </td>
                                <td style="padding: 0.85rem 1rem; color: #38bdf8; font-weight: 600; vertical-align: middle;">
                                    ₱{{ number_format($product->price, 2) }}
                                </td>
                                <td style="padding: 0.85rem 1rem; vertical-align: middle;">
                                    <div style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                        @if(auth()->user()->role === 'admin')
                                            <!-- Admin Subtract Stock Button -->
                                            <form action="{{ route('product.adjustStock', $product->id) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="subtract">
                                                <button type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }}
                                                        style="width: 26px; height: 26px; display: inline-flex; align-items: center; justify-content: center; border-radius: 0.375rem; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.12); color: #cbd5e1; font-weight: 700; cursor: {{ $product->stock <= 0 ? 'not-allowed' : 'pointer' }}; opacity: {{ $product->stock <= 0 ? '0.4' : '1' }}; transition: all 0.2s;"
                                                        onmouseover="if(!this.disabled){ this.style.background='rgba(239, 68, 68, 0.2)'; this.style.color='#f87171'; }"
                                                        onmouseout="this.style.background='rgba(255, 255, 255, 0.05)'; this.style.color='#cbd5e1';">
                                                    −
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Stock Badge -->
                                        @if($product->stock > 10)
                                            <span style="background: rgba(16, 185, 129, 0.15); color: #6ee7b7; border: 1px solid rgba(16, 185, 129, 0.25); padding: 0.2rem 0.55rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; white-space: nowrap;">
                                                {{ $product->stock }} in stock
                                            </span>
                                        @elseif($product->stock > 0)
                                            <span style="background: rgba(245, 158, 11, 0.15); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.25); padding: 0.2rem 0.55rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; white-space: nowrap;">
                                                {{ $product->stock }} low stock
                                            </span>
                                        @else
                                            <span style="background: rgba(239, 68, 68, 0.15); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.25); padding: 0.2rem 0.55rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; white-space: nowrap;">
                                                Out of stock
                                            </span>
                                        @endif

                                        @if(auth()->user()->role === 'admin')
                                            <!-- Admin Add Stock Button -->
                                            <form action="{{ route('product.adjustStock', $product->id) }}" method="POST" style="margin: 0;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="action" value="add">
                                                <button type="submit"
                                                        style="width: 26px; height: 26px; display: inline-flex; align-items: center; justify-content: center; border-radius: 0.375rem; background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.12); color: #cbd5e1; font-weight: 700; cursor: pointer; transition: all 0.2s;"
                                                        onmouseover="this.style.background='rgba(16, 185, 129, 0.2)'; this.style.color='#6ee7b7';"
                                                        onmouseout="this.style.background='rgba(255, 255, 255, 0.05)'; this.style.color='#cbd5e1';">
                                                    +
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                                <td style="padding: 0.85rem 1rem; vertical-align: middle; text-align: right;">
                                    @if(auth()->user()->role === 'admin')
                                        <div style="display: inline-flex; gap: 0.5rem; justify-content: flex-end;">
                                            <a href="{{ route('product.edit', $product->id) }}" 
                                               style="background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.3); color: #fbbf24; padding: 0.4rem 0.8rem; border-radius: 0.5rem; text-decoration: none; font-size: 0.775rem; font-weight: 600; transition: all 0.2s;"
                                               onmouseover="this.style.background='rgba(245, 158, 11, 0.25)';"
                                               onmouseout="this.style.background='rgba(245, 158, 11, 0.15)';">
                                                Edit
                                            </a>
                                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');" style="margin: 0; display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 0.4rem 0.8rem; border-radius: 0.5rem; cursor: pointer; font-size: 0.775rem; font-weight: 600; transition: all 0.2s;"
                                                        onmouseover="this.style.background='rgba(239, 68, 68, 0.25)';"
                                                        onmouseout="this.style.background='rgba(239, 68, 68, 0.15)';">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <!-- Regular User Buy Button -->
                                        <form action="{{ route('product.buy', $product->id) }}" method="POST" style="margin: 0; display: inline;">
                                            @csrf
                                            <button type="submit" {{ $product->stock <= 0 ? 'disabled' : '' }}
                                                    style="background: {{ $product->stock > 0 ? 'linear-gradient(135deg, #6366f1, #4f46e5)' : 'rgba(255, 255, 255, 0.05)' }}; border: 1px solid {{ $product->stock > 0 ? 'rgba(99, 102, 241, 0.4)' : 'rgba(255, 255, 255, 0.08)' }}; color: {{ $product->stock > 0 ? '#ffffff' : '#64748b' }}; padding: 0.4rem 1rem; border-radius: 0.5rem; cursor: {{ $product->stock > 0 ? 'pointer' : 'not-allowed' }}; font-size: 0.775rem; font-weight: 600; transition: all 0.2s;"
                                                    onmouseover="if(!this.disabled){ this.style.opacity='0.9'; }"
                                                    onmouseout="this.style.opacity='1';">
                                                {{ $product->stock > 0 ? 'Buy' : 'Sold Out' }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 3rem 1rem; text-align: center; color: #64748b;">
                                    <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔍</div>
                                    <div style="font-size: 1rem; font-weight: 500; color: #94a3b8;">No products found</div>
                                    <p style="font-size: 0.8rem; margin: 0.3rem 0 0 0;">Try adjusting your search query or add new products.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Dark Mode Pagination -->
            <div style="margin-top: 1.5rem;" class="dark-pagination">
                {{ $products->appends(['search' => request('search')])->links() }}
            </div>

        </div>
    </div>

    <style>
        .dark-pagination nav div {
            color: #94a3b8 !important;
        }
        .dark-pagination nav span,
        .dark-pagination nav a {
            background-color: #0e1327 !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            color: #cbd5e1 !important;
        }
        .dark-pagination nav a:hover {
            background-color: #1e293b !important;
            color: #ffffff !important;
        }
        .dark-pagination nav span[aria-current="page"] span {
            background-color: #6366f1 !important;
            color: #ffffff !important;
            border-color: #6366f1 !important;
        }
    </style>
</x-app-layout>