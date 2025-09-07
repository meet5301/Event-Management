<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body style="display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f5f5f5; font-family: Arial, sans-serif;">

    <div class="container" style="width: 100%; max-width: 400px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
        <div class="box-edit"> 
            <h1 style="text-align: center; color: #333;">Edit</h1> 
            
            <form action="/Edit" method="post" style="display: flex; flex-direction: column;">
                @csrf
                {{method_field('PUT')}}
                <input type="hidden" required name="id" value="{{$data['id']}}">   

                <label style="font-weight: bold; margin-top: 10px;">Name</label>
                <input type="text" name="name" value="{{$data['name']}}" required 
                    style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%;">

                <label style="font-weight: bold; margin-top: 10px;">Contact Number</label>
                <input type="text" name="contact" value="{{$data['contact']}}" required 
                    style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%;">

                <label style="font-weight: bold; margin-top: 10px;">Equipment</label>
                <input type="text" name="equipment" value="{{$data['equipment']}}" required 
                    style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%;">

                <label for="event-type" style="font-weight: bold; margin-top: 10px;">Event Type:</label>
                <select id="event-type" name="event_type" required 
                    style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%; background: #fff;">
                    <option value="">--Select Event Type--</option>
                    <option value="wedding">Wedding</option>
                    <option value="corporate">Corporate</option>
                    <option value="birthday">Birthday</option>
                    <option value="conference">Conference</option>
                    <option value="other">Other</option>
                </select>

                <label for="food-type" style="font-weight: bold; margin-top: 10px;">Food Type:</label>
                <select id="food-type" name="food_type" required 
                    style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%; background: #fff;">
                    <option value="">--Select Food Type--</option>
                    <option value="veg">Vegetarian</option>
                    <option value="non-veg">Non-Vegetarian</option>
                    <option value="mixed">Mixed</option>
                </select>

                <label style="font-weight: bold; margin-top: 10px;">Place</label>
                <input type="text" name="place" value="{{$data['place']}}" required 
                    style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%;">

                <label style="font-weight: bold; margin-top: 10px;">Number Of People</label>
                <input type="text" name="number_people" value="{{$data['number_people']}}" required 
                    style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%;">

                <label style="font-weight: bold; margin-top: 10px;">Date</label>
                <input type="text" name="date" value="{{$data['date']}}" required 
                    style="padding: 8px; border: 1px solid #ccc; border-radius: 4px; width: 100%;">

                <input type="submit" class="btn" value="Edit" name="Edit" 
                    style="margin-top: 15px; background: #28a745; color: white; border: none; padding: 10px; border-radius: 4px; cursor: pointer; font-size: 16px; width: 100%;">
                
                @if($errors->any())
                    <span style="color: red; text-align: center; display: block; margin-top: 10px;">
                        <h4>{{$errors->first()}}</h4>
                    </span>
                @endif
            </form>
        </div>
    </div>

</body>
</html>
