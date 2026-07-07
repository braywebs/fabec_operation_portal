<!-- Summary Cards Partial -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
    
    @foreach($cards ?? [] as $card)
    <div style="background: white; border-radius: 12px; padding: 1rem; text-align: center; box-shadow: 0 5px 20px rgba(0,0,0,0.06); border-left: 4px solid {{ $card['color'] ?? '#667eea' }};">
        <div style="font-size: 0.7rem; color: #666; text-transform: uppercase; letter-spacing: 0.5px;">
            {{ $card['label'] ?? '' }}
        </div>
        <div style="font-size: 1.8rem; font-weight: 700; color: {{ $card['color'] ?? '#667eea' }};">
            {{ $card['value'] ?? 0 }}
        </div>
        @if(isset($card['sub_value']))
        <div style="font-size: 0.7rem; color: #999; margin-top: 0.25rem;">
            {{ $card['sub_value'] }}
        </div>
        @endif
    </div>
    @endforeach
    
</div>