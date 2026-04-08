<form action="{{ route('imageGallery.update', $gallery_image->id) }}" method="POST" enctype="multipart/form-data">
    <input name="_method" type="hidden" value="PATCH">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title h6">Edit Gallery Image</h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal">
        </button>
    </div>
    <div class="modal-body">
        <div class="row gy-1">
            <div class=" col-md-12" style="padding: 16px 27px;">
                <input type="file" name="file" class="form-control" id="file" required />
                <img src="{{ url('public/gallery_images/'.$gallery_image->image) }}" style="height: 93px;padding: 6px 9px 2px 8px;">
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Update</button>
    </div>
</form>
