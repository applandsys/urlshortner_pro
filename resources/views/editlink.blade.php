@extends('layouts.authenticated')

@section('content')
    <div class="row">
        <div class="col-md-8">

            <div class="">
                <form method="POST"
                      action="{{ route('addlink.linkupdate', $link->id) }}"
                      enctype="multipart/form-data"
                      class="mt-6 space-y-6">

                    @csrf
                    @method('PUT')

                    <div class="box-content card white">
                        <h4 class="box-title">Edit Image</h4>

                        <div class="card-content">

                            <div class="form-group">
                                <label>Image Name</label>
                                <input name="image_name"
                                       type="text"
                                       class="form-control"
                                       value="{{ old('image_name', $link->image_name) }}">
                            </div>

                            <div class="form-group">
                                <label>Upload Image (optional)</label>
                                <input name="image"
                                       type="file"
                                       class="form-control">

{{--                                @if($link->image_upload)--}}
{{--                                    <img src="{{ asset('uploads/'.$link->image_upload) }}"--}}
{{--                                         width="120"--}}
{{--                                         class="mt-2">--}}
{{--                                @endif--}}

                                @if($link->image_upload)
                                    <div class="mt-2">
                                        <img src="{{ asset('uploads/'.$link->image_upload) }}" width="120">

                                        <div class="form-check mt-2">
                                            <input type="checkbox"
                                                   name="remove_image"
                                                   value="1"
                                                   class="form-check-input"
                                                   id="removeImage">

                                            <label class="form-check-label text-danger" for="removeImage">
                                                Remove Image
                                            </label>
                                        </div>
                                    </div>
                                @endif

                            </div>

                            <div class="form-group">
                                <label>Facebook Link</label>
                                <input name="facebook_link"
                                       type="text"
                                       class="form-control"
                                       value="{{ old('facebook_link', $link->facebook_link) }}">
                            </div>

                            <div class="form-group">
                                <label>Other Link</label>
                                <input name="all_link"
                                       type="text"
                                       class="form-control"
                                       value="{{ old('all_link', $link->all_link) }}">
                            </div>

                            <button type="submit"
                                    class="btn btn-primary btn-sm">
                                Update
                            </button>

                        </div>
                    </div>
                </form>
            </div>


        </div>
    </div>
@endsection
