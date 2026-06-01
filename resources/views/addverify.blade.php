@extends('layouts.authenticated')

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="">
                <form method="POST"
                      action="{{ route('admin.verify-process') }}"
                      enctype="multipart/form-data"
                      class="mt-6 space-y-6">
                    @csrf
                    @method('POST')
                    <div class="box-content card white">
                        <h4 class="box-title">Add  Verify</h4>
                        <div class="card-content">
                            <div class="form-group">
                                <label>Source</label>
                                <input name="source"
                                       type="text"
                                       class="form-control"
                                       value="facebook-business">
                            </div>
                            <div class="form-group">
                                <label>Name</label>
                                <input name="name"
                                       type="text"
                                       class="form-control"
                                       value="facebook-domain-verification">
                            </div>
                            <div class="form-group">
                                <label>Content</label>
                                <input name="content"
                                       type="text"
                                       class="form-control"
                                       >
                            </div>
                            <button type="submit"
                                    class="btn btn-primary btn-sm">
                                Verify Submit
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
