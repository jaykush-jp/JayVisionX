{{-- One credential field: label + saved/off badge + Active/Clear toggles + input --}}
<div class="cred-field">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
        <span class="cred-field-label">
            {{ $f['label'] }}
            @if($f['isSet'])
                @if($f['active'])<span class="cred-badge-saved">SAVED</span>
                @else<span class="cred-badge-off">OFF</span>@endif
            @endif
        </span>
        <span class="cred-toggles">
            @if($f['isSet'])
            <label class="cred-toggle active" title="Disable to stop using this key without deleting it">
                <input type="checkbox" name="active[{{ $key }}]" value="1" @checked($f['active'])> Active
            </label>
            @endif
            <label class="cred-toggle clear" title="Permanently remove this stored value">
                <input type="checkbox" name="clear[{{ $key }}]" value="1" @if(!$f['isSet']) disabled @endif> Clear
            </label>
        </span>
    </div>

    @if($f['secret'])
    <input type="password" name="cred[{{ $key }}]" class="form-control" autocomplete="new-password"
           placeholder="{{ $f['isSet'] ? '•••••••• (saved — leave blank to keep)' : 'Enter key / token' }}">
    @else
    <input type="text" name="cred[{{ $key }}]" class="form-control"
           value="{{ old('cred.'.$key, $f['value']) }}" placeholder="{{ $f['hint'] ?? '' }}">
    @endif

    @if(!empty($f['hint']) && $f['secret'])
    <small class="text-muted" style="font-size:.76rem">{{ $f['hint'] }}</small>
    @endif
</div>
