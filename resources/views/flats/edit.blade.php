@extends('welcome');
@section('content')
@php
$hobbies = explode(',',$flat->hobbies);
@endphp
    <form action="/update/{{$flat->id}}" method="POST">
        @csrf
        <div class="span9">
            <div class="content">

                <div class="module">
                    <div class="module-head">
                        <h3>Flat Members Info</h3>
                    </div>
                    <div class="module-body">

                        <br />
                        <div class="form-horizontal row-fluid">
                            <div class="control-group">
                                <label class="control-label" for="basicinput">Name<span style="color:red">*</span></label>
                                <div class="controls">
                                    <input type="text" name="name" id="basicinput" placeholder="Flat Owner Name"
                                        class="span8" value="{{ $flat->name }}">


                                </div>
                                @error('name')
                                    <span style="color:red">please enter name</span>
                                @enderror
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="basicinput">Flat Number <span
                                        style="color:red">*</span></label>
                                <div class="controls">
                                    <textarea class="span8" rows="5" name="address" value="">{{ $flat->address }}</textarea>
                                </div>
                                @error('address')
                                    <span style="color: red">please enter address</span>
                                @enderror
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="basicinput">Mobile No: <span style="color:red">*</span></label>
                                <div class="controls">
                                    <input data-title="MobileNo" type="text" name="mobile"
                                        value="{{$flat->mobile}}" placeholder="Flat Owners Mobile Number"
                                        data-original-title="" class="span8 tip">

                                </div>
                                @error('mobile')
                                    <span style="color:red">please enter mobile no</span>
                                @enderror
                            </div>
                            <div class="control-group">
                                <label class="control-label" for="basicinput">Email <span style="color:red">*</span></label>
                                <div class="controls">
                                    <input data-title="Admin Email" type="text" name="email"
                                        value="{{ $flat->email }}" placeholder="Flat Owners Email"
                                        data-original-title="" class="span8 tip">

                                </div>
                                @error('email')
                                    <span style="color:red">please enter email</span>
                                @enderror
                            </div>
 
                            <div class="control-group">
                                <label class="control-label">Hobbies</label>
                                <div class="controls">
                                    <label class="checkbox inline">
                                        <input type="checkbox" name="hobbies[]" value="Sports"
                                            {{ in_array('Sports', $hobbies) ? 'checked' : '' }}>
                                        Sports
                                    </label>
                                    <label class="checkbox inline">
                                        <input type="checkbox" name="hobbies[]" value="Music"
                                            {{ in_array('Music', $hobbies) ? 'checked' : '' }}>
                                        Music
                                    </label>
                                    <label class="checkbox inline">
                                        <input type="checkbox" name="hobbies[]" value="Travelling"
                                            {{ in_array('Travelling', $hobbies) ? 'checked' : '' }}>
                                        Travelling
                                    </label>
                                </div>
                            </div>

                            <div class="control-group">
                                <label class="control-label">Place</label>
                                <div class="controls">
                                    <select id="country" name="place" class="span8" onchange="loadStates()">
                                        <option value="">Select Place</option>
                                        <option value="Wing A" {{ $flat->place == 'Wing A' ? 'selected' : '' }}>Wing A</option>
                                        <option value="Wing B" {{ $flat->place == 'Wing B' ? 'selected' : '' }}>Wing B</option>
                                    </select>
                                </div>
                            </div>

                            <div class="control-group">
                                <label class="control-label">Food <span style="color: red">*</span></label>
                                <div class="controls">
                                    <label class="radio inline">
                                        <input type="radio" name="food" id="optionsRadios1" value="Veg"
                                            {{ $flat->food == 'Veg' ? 'checked' : '' }}>
                                        Veg
                                    </label>
                                    <label class="radio inline">
                                        <input type="radio" name="food" id="optionsRadios2" value="NonVeg"
                                            {{ $flat->food == 'NonVeg' ? 'checked' : '' }}>
                                        NonVeg
                                    </label>
                                </div>
                                @error('food')
                                    <span style="color: red">please select food</span>
                                @enderror
                            </div>

                            <div class="control-group">
                                <div class="controls">
                                    <button type="submit" class="btn-warning">Submit Form</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



            </div><!--/.content-->
        </div><!--/.span9-->
    </form>

@endsection