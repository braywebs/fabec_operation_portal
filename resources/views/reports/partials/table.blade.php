<!-- Report Table Partial -->
<div class="table-container" style="background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.06);">
    <table class="report-table" style="width: 100%; border-collapse: collapse;">
        <thead style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <tr>
                @foreach($headers ?? [] as $header)
                <th style="padding: 1rem; text-align: left; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; white-space: nowrap;">
                    {{ $header }}
                </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows ?? [] as $row)
            <tr style="transition: background 0.2s ease; border-bottom: 1px solid #f0f0f0;">
                @foreach($row as $cell)
                <td style="padding: 1rem; vertical-align: middle;">
                    @if(is_array($cell))
                        {!! $cell['html'] ?? $cell['value'] ?? '' !!}
                    @else
                        {{ $cell }}
                    @endif
                </td>
                @endforeach
            </tr>
            @empty
            <tr>
                <td colspan="{{ count($headers ?? []) }}" style="text-align: center; padding: 3rem; color: #999;">
                    <i style="font-size: 2rem;">📭</i>
                    <p style="margin-top: 0.5rem;">No data available for this report.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
        @if(isset($totals))
        <tfoot style="background: #f7fafc; font-weight: 700;">
            <tr>
                @foreach($totals as $total)
                <td style="padding: 1rem; border-top: 2px solid #e2e8f0;">
                    {{ $total }}
                </td>
                @endforeach
            </tr>
        </tfoot>
        @endif
    </table>
</div>