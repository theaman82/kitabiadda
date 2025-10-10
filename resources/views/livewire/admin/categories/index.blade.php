<div class="max-w-4xl mt-10  mx-auto">
    <div class="flex justify-between">
        <h1 class="text-xl text-[#19183B]">Categories Management</h1>

        <div class="flex gap-5 ">
            <form action="">
                <input type="search" class="px-2 py-2 border  rounded" placeholder="Search here Categories...">
            </form>
            <a wire:navigate href="{{ route('categories.create') }}" class="px-3 py-2  bg-[#19183B] text-white rounded">
                Create New Category
            </a>
        </div>
    </div>
    <table class="w-full">
        <thead>
            <tr class="w-full flex mt-10 text-xs  bg-[#E7F2EF] justify-between ">
                <th class="px-3 py-3">CATEGORY DETAILS</th>
                <th class="px-3 py-3">PARENT</th>
                <th class="px-3 py-3">STATUS</th>
                <th class="px-3 py-3">ACTIONS </th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $cat)
                <tr class="w-full border flex justify-between">
                    <td class="p-3">{{ $cat->name }}</td>
                    <td class="p-2">{{ $cat->parent->name ?? 'No Parent' }}</td>
                    <td class=" p-2">Active</td>
                    <td class=" p-2">
                        <a href="">view</a>
                        <a href="">Edit</a>
                        <a href="">Delete</a>
                    </td>
                </tr>
            @empty
            @endforelse
        </tbody>
    </table>
    <div>
        {{ $categories->links() }}
    </div>
</div>
