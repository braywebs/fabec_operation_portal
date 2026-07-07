<!-- Report Filters Partial -->
<div class="filter-section" style="background: white; border-radius: 15px; padding: 1.5rem; margin-bottom: 2rem; box-shadow: 0 5px 20px rgba(0,0,0,0.06);">
    <form method="GET" action="{{ route('reports.preview', $reportType ?? '') }}" id="filterForm">
        <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-end;">
            
            <div style="flex: 1; min-width: 180px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #666; margin-bottom: 0.3rem; text-transform: uppercase; letter-spacing: 0.5px;">From Date</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}" style="width: 100%; padding: 0.6rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; transition: all 0.3s ease; font-size: 0.95rem;">
            </div>
            
            <div style="flex: 1; min-width: 180px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #666; margin-bottom: 0.3rem; text-transform: uppercase; letter-spacing: 0.5px;">To Date</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}" style="width: 100%; padding: 0.6rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; transition: all 0.3s ease; font-size: 0.95rem;">
            </div>
            
            @if(isset($departments))
            <div style="flex: 1; min-width: 180px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #666; margin-bottom: 0.3rem; text-transform: uppercase; letter-spacing: 0.5px;">Department</label>
                <select name="department" class="form-control" style="width: 100%; padding: 0.6rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; transition: all 0.3s ease; font-size: 0.95rem;">
                    <option value="">All Departments</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            
            @if(isset($sites))
            <div style="flex: 1; min-width: 180px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: #666; margin-bottom: 0.3rem; text-transform: uppercase; letter-spacing: 0.5px;">Site</label>
                <select name="site" class="form-control" style="width: 100%; padding: 0.6rem 1rem; border: 2px solid #e2e8f0; border-radius: 10px; transition: all 0.3s ease; font-size: 0.95rem;">
                    <option value="">All Sites</option>
                    @foreach($sites as $site)
                        <option value="{{ $site }}" {{ request('site') == $site ? 'selected' : '' }}>{{ $site }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            
            <div style="flex: 0 0 auto; display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary" style="padding: 0.6rem 1.5rem; border: none; border-radius: 10px; font-weight: 600; background: linear-gradient(135deg, #667eea, #764ba2); color: white; cursor: pointer;">
                    <i class="fas fa-search"></i> Apply Filters
                </button>
                <a href="{{ route('reports.preview', $reportType ?? '') }}" class="btn btn-secondary" style="padding: 0.6rem 1.5rem; border: none; border-radius: 10px; font-weight: 600; background: #e2e8f0; color: #4a5568; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-undo"></i> Reset
                </a>
            </div>
            
        </div>
    </form>
</div>