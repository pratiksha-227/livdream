<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-light">
            <tr>
                <th class="border-0 bulk-checkbox-header d-none" style="width: 40px;">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAll">
                    </div>
                </th>
                <th class="border-0 text-center" style="width: 60px;">Sr No</th>
                <th class="border-0">Product</th>
                <th class="border-0 text-center">Code</th>
                <th class="border-0 text-center">Company</th>
                <th class="border-0 text-center">Category</th>
                <th class="border-0 text-center">Warranty</th>
                <th class="border-0 text-center">Price</th>
                <th class="border-0 text-center">Selling Price</th>
                <th class="border-0 text-center" style="width: 100px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $index => $product)
                <tr class="hover-lift" data-product-id="{{ $product->id }}">
                    <td class="bulk-checkbox-cell d-none">
                        <div class="form-check">
                            <input class="form-check-input selectItem" type="checkbox" name="ids[]" value="{{ $product->id }}">
                        </div>
                    </td>
                    <td class="text-center">{{ $products->firstItem() + $index }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="product-image shadow-sm" style="width: 50px; height: 50px; border-radius: 8px; overflow: hidden;">
                                @if ($product->images->isNotEmpty() && $product->images->first()->image_path)
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                        alt="{{ $product->name }}" 
                                        class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="w-100 h-100 bg-light d-flex align-items-center justify-content-center">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $product->name }}</h6>
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="badge bg-light text-dark shadow-sm">
                            {{ $product->product_code ?? '--' }}
                        </span>
                    </td>
                    <td class="text-center">{{ $product->company->name ?? '--' }}</td>
                    <td class="text-center">
                        <span class="badge bg-primary-subtle text-primary shadow-sm">
                            {{ $product->category->name ?? '--' }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($product->warranty_period)
                            <span class="badge bg-success-subtle text-success shadow-sm">
                                {{ $product->warranty_period }} {{ $product->warranty_type }}
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary shadow-sm">No Warranty</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="fw-medium">
                            @if($product->images->first())
                                {{ $product->images->first()->purchase_cost ? '₹' . $product->images->first()->purchase_cost : '--' }}
                            @else
                                --
                            @endif
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="fw-medium text-success">
                            @if($product->images->first())
                                {{ $product->images->first()->selling_price ? '₹' . $product->images->first()->selling_price : '--' }}
                            @else
                                --
                            @endif
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a class="dropdown-item hover-lift" href="{{ route('product.show', $product->id) }}">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a class="dropdown-item hover-lift" href="{{ route('product.edit', $product->id) }}">
                                <i class="fas fa-pencil-alt"></i>
                            </a>
                            <form action="{{ route('product.destroy', $product->id) }}" method="POST" class="delete-form">
                                @csrf
                                @method('DELETE')
                                <button class="dropdown-item text-danger border-0 bg-transparent" type="submit" title="Delete">
                                    <i class="fa-solid fa-trash fa-lg" style="color: #ec1313;"></i> 
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div> 