

<table class="table-auto w-full border bg-gray-500">
    <p class="bg-gray-500 text-black-500 font-large text- bold text-center text-4xl">POSTS</p>

    <thead class="bg-gray-500 text-black">
        <tr>
            <th class="border px-6 py-3 text-center font-large text-bold">ID</th>
            <th class="border px-6 py-3 text-center font-large text-bold">Title</th>
            <th class="border px-6 py-3 text-center font-large text-bold">Content</th>
            <th class="border px-6 py-3 text-center font-large text-bold">Is Archieved?</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($posts as $post)
            <livewire:posts.table-row :post="$post" :key="$post->id"/>
        @endforeach
    </tbody>
</table>
