@props(['server' => null])
<div class="card content-card mb-4">
    <div class="card-header card-section-header"><h5 class="card-section-title mb-0">Additional server details</h5></div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="cpu_model">CPU model</label><input class="form-control" id="cpu_model" name="cpu_model" maxlength="255" value="{{ old('cpu_model', $server->cpu_model ?? '') }}"></div>
            <div class="col-md-4"><label class="form-label" for="network_type">Network type</label><input class="form-control" id="network_type" name="network_type" maxlength="255" value="{{ old('network_type', $server->network_type ?? '') }}"></div>
            <div class="col-md-4"><label class="form-label" for="link_speed">Link speed</label><input class="form-control" id="link_speed" name="link_speed" maxlength="255" value="{{ old('link_speed', $server->link_speed ?? '') }}" placeholder="1 Gbit/s"></div>
            <div class="col-md-4"><label class="form-label" for="transferable">Transferable</label><select class="form-select" id="transferable" name="transferable"><option value="0" @selected(old('transferable', $server->transferable ?? 0) == 0)>No</option><option value="1" @selected(old('transferable', $server->transferable ?? 0) == 1)>Yes</option></select></div>
            <div class="col-12"><label class="form-label" for="additional_disks">Additional disks</label><textarea class="form-control" id="additional_disks" name="additional_disks" rows="3" maxlength="10000" placeholder="One disk per line">{{ old('additional_disks', $server->additional_disks ?? '') }}</textarea><small class="text-muted">Keep the primary disk above; list additional disks here, one per line.</small></div>
        </div>
    </div>
</div>
