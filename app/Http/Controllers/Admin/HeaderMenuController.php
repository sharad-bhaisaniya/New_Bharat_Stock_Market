<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeaderMenu;
use App\Models\HeaderSetting;
use Illuminate\Http\Request;

class HeaderMenuController extends Controller
{
    public function index()
    {
        $menus = HeaderMenu::orderBy('order_no')->paginate(10);
        $settings = HeaderSetting::first(); // ADD THIS

        return view('admin.header.index', compact('menus', 'settings'));
    }

   public function create()
{
    $count = HeaderMenu::where('show_in_header', 1)->count();
    // if ($count >= 7) {
    //     return redirect()->route('admin.header-menus.index')
    //         ->with('error', 'You can only show maximum 7 menus in header.');
    // }

    // 🟦 Fetch old settings if exist
    $settings = HeaderSetting::first();
      $orders = HeaderMenu::pluck('order_no'); 

    return view('admin.header.create', compact('settings','orders'));
}

 public function store(Request $request)
{
    // 🟦 Update/Create Header Settings (ONLY ONE RECORD)
    HeaderSetting::updateOrCreate(
        ['id' => 1], // always first record
        [
            'website_name'  => $request->website_name,
            'logo_svg'      => $request->logo_svg,
            'button_text'   => $request->button_text,
            'button_link'   => $request->button_link,
            'button_active' => $request->button_active ? 1 : 0,
        ]
    );

    // 🟥 If menu switched ON then insert menu
    if ($request->title) {
        $request->validate([
            'title'    => 'required|string|max:100',
            'slug'     => 'required|string|unique:header_menus,slug',
            'link'     => 'required|string',
            'order_no' => 'required|integer|unique:header_menus,order_no',
        ]);

        HeaderMenu::create([
            'icon_svg'       => $request->icon_svg,
            'title'          => $request->title,
            'slug'           => $request->slug,
            'link'           => $request->link,
            'order_no'       => $request->order_no,
            'show_in_header' => $request->show_in_header ? 1 : 0,
            'status'         => $request->status ? 1 : 0,
        ]);
    }

    return redirect()->route('admin.header-menus.index')
        ->with('success', 'Header updated successfully!');
}

  public function toggleStatus(HeaderMenu $menu)
    {
        $menu->status = !$menu->status;
        $menu->save();

        return response()->json([
            'success' => true,
            'status' => $menu->status
        ]);
    }

    public function quickUpdate(Request $request, HeaderMenu $menu)
    {
        $data = $request->only('title','slug','link','order_no');

        // checkbox fix
        $data['show_in_header'] = $request->has('show_in_header') ? 1 : 0;

        $menu->update($data);

        return redirect()->back()->with('success', 'Menu Updated Successfully');
    }



    public function destroy(HeaderMenu $header_menu)
    {
        $header_menu->delete();
        return back()->with('success', 'Menu deleted successfully!');
    }
}
