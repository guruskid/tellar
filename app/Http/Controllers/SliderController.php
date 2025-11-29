<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Onboarding = Slider::where('type', 'onboard')->get();
        $AppSliders = Slider::where('type', 'app')->get();
        $WebSliders = Slider::where('type', 'web')->get();
        return view('account.slider', compact('Onboarding', 'AppSliders', 'WebSliders'));
    }

    public function onboard(Request $request)
    {
        $request->validate([
            'subtitle' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
            'image' => 'required|image',
        ]);

        $image = $request->file('image');
        $filename = 'onboarding_' . now()->format('Ymd_His') . '.jpg';
        $path = 'sliders/' . $filename;

        // Compress and save image without changing dimensions
        $manager = new ImageManager(new Driver());
        $img = $manager->read($image)->encode(new JpegEncoder(quality: 75));

        // Store in public disk
        Storage::disk('public')->put($path, $img);

        Slider::create([
            'sub_title' => $request->subtitle,
            'title' => $request->title,
            'description' => $request->description,
            'image' => $path,
            'type' => 'onboard',
            'status' => 'inactive',
        ]);

        return redirect()->route('slider.index')
            ->with('success', 'Onboarding slider uploaded successfully.');
    }

    public function app(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
        ]);

        // Get the uploaded file
        $image = $request->file('image');
        $filename = 'app_' . now()->format('Ymd_His') . '.jpg';
        $path = 'sliders/' . $filename;

        // Compress and save image without changing dimensions
        $manager = new ImageManager(new Driver());
        $img = $manager->read($image)->encode(new JpegEncoder(quality: 75));

        // Store in public disk
        Storage::disk('public')->put($path, $img);
        $path = $image->storeAs('sliders', $filename, 'public');

        // Save to database
        Slider::create([
            'image' => $path,
            'type' => 'app',
            'status' => 'inactive',
        ]);

        return redirect()->route('slider.index')
            ->with('success', 'App slider image uploaded successfully.');
    }


    public function web(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
            'section' => 'required|string',
        ]);

        $image = $request->file('image');
        $filename = 'web_' . now()->format('Ymd_His') . '.jpg';
        $path = 'sliders/' . $filename;

        // Make and compress the image without changing dimensions
        $manager = new ImageManager(new Driver());
        $img = $manager->read($image)->encode(new JpegEncoder(quality: 75));

        // Store in public disk
        Storage::disk('public')->put($path, $img);


        Slider::create([
            'image' => $path,
            'type' => 'web',
            'section' => $request->section,
            'status' => 'inactive',
        ]);

        return redirect()->route('slider.index')->with('success', 'Web slider image uploaded successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($slider)
    {
        $slider = Slider::findOrFail($slider);

        // Delete image from storage if it exists
        if ($slider->image && Storage::disk('public')->exists($slider->image)) {
            Storage::disk('public')->delete($slider->image);
        }

        // Delete the slider record
        $slider->delete();

        return redirect()->route('slider.index')->with('success', 'Slider image deleted successfully.');
    }


    public function active($id)
    {
        $slider = Slider::findOrFail($id);
        $slider->status = 'active';
        $slider->save();

        return redirect()->route('slider.index')->with('success', 'Slider activated successfully.');
    }

    public function inactive($id)
    {
        $slider = Slider::findOrFail($id);
        $slider->status = 'inactive';
        $slider->save();

        return redirect()->route('slider.index')->with('success', 'Slider deactivated successfully.');
    }

    public function getOnboardingSliders()
    {
        $sliders = Slider::where('type', 'onboard')
            ->where('status', 'active')
            ->select('sub_title', 'title', 'description', 'image')
            ->get()
            ->map(function ($item) {
                $item->image = asset('storage/' . $item->image); // FULL URL
                return $item;
            });

        return response()->json([
            'status' => 'success',
            'data' => $sliders
        ], 200);
    }
}
