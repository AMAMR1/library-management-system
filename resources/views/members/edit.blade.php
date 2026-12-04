<h1>
    Member Editing Form
</h1>
    
    @if ($errors->any())
        <div style="padding: 10px; background-color: #fee2e2; color: #7f1d1d; border-radius: 6px; margin-bottom: 15px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @error('name')
    <span class="text-red-500">{{ $message }}</span>
@enderror
    <form action="{{ route('members.update',$member->id) }}" method="post">
        @csrf
        @method('put')
        <label for="name"> name : </label>
        <input type="text" name="name" id="name" placeholder="Enter a Member name" value="{{ old('name',$member->name) }}">
        <br>
        <label for="email"> email : </label>
        <input type="email" name="email" id="email" placeholder="Enter the member's email" value="{{old('email',$member->email)}}">
        <br>
        <label for="phone"> Phone : </label>
        <input type="phone" name="phone" id="phone" placeholder="Enter the member's phone" value="{{old('phone',$member->phone)}}">


        <br>
        <button type="submit" >Update Member</button>
    </form>
    
