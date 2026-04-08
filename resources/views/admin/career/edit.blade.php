<form action="{{ route('jobs.update', $video_link->id) }}" method="POST">
    <input name="_method" type="hidden" value="PATCH">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title h6">Edit Job Details</h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal">
        </button>
    </div>
    <div class="modal-body">
        <div class="row gy-1">
            <div class=" col-md-12" style="padding: 16px 27px;">
                <input type="text" name="name" class="form-control" id="name" value="{{ $video_link->name }}" required />
                <br>
                <input type="text" name="location" class="form-control" id="location" value="{{ $video_link->location }}" required />
                <br>
                <input type="text" name="experience" class="form-control" id="experience" value="{{ $video_link->experience }}" required />
                <br>
                <input type="checkbox" id="on_site" name="on_site" value="1" {{ $video_link->on_site == 1 ? 'checked' : '' }}>
                <label for="on_site"> On Site</label><br>
                <input type="checkbox" id="full_time" name="full_time" value="1" {{ $video_link->full_time == 1 ? 'checked' : '' }}>
                <label for="full_time"> Full Time</label><br>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>
