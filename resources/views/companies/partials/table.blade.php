<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Sr No</th>
                <th>Company Name</th>
                <th>Type</th>
                <th>City</th>
                <th>Sales Executive</th>
                <th>Phone Number</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @if($companies->isEmpty())
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <div class="text-muted">No companies found.</div>
                    </td>
                </tr>
            @else
                @foreach($companies as $index => $company)
                    @php
                        $salesExecutive = $company->contacts->firstWhere('type', 'Sales Executive');
                        $serial = ($companies->currentPage() - 1) * $companies->perPage() + $index + 1;
                    @endphp
                    <tr>
                        <td>{{ $serial }}</td>
                        <td>{{ $company->name }}</td>
                        <td>{{ $company->type }}</td>
                        <td>{{ $company->city }}</td>
                        <td>{{ $salesExecutive->name ?? '-' }}</td>
                        <td>
                            @if($salesExecutive && $salesExecutive->phone)
                                @php
                                    $phones = $salesExecutive->phone;
                                    if (is_array($phones)) {
                                        echo implode(', ', $phones);
                                    } elseif (is_string($phones) && str_starts_with($phones, '[')) {
                                        echo implode(', ', json_decode($phones, true));
                                    } else {
                                        echo $phones;
                                    }
                                @endphp
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $company->is_active ? 'success' : 'danger' }}">
                                {{ $company->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="py-2 px-2">
                            <div class="d-flex flex-column flex-md-row gap-2">
                                <a href="{{ route('companies.show', $company->id) }}" class="dropdown-item text-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('companies.edit', $company->id) }}" class="dropdown-item" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('companies.destroy', $company->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this company?');" class="w-100 w-md-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger border-0 bg-transparent" title="Delete">
                                        <i class="fa-solid fa-trash fa-lg" style="color: #ec1313;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div> 