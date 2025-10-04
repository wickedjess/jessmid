<tr class="{{ $post->is_archived ? 'bg-yellow-700 text-white-500' : '' }}">
    <td class="border px-6 py-2 text-center">{{ $post->id }}</td>
    <td class="border px-6 py-2 text-center">{{ $post->title }}</td>
    <td class="border px-6 py-2 text-center">{{ $post->content }}</td>
    <td class="border px-6 py-2 text-center">{!! $post->is_archived ? '<button class="bg-red-400 text-white-50 px-3 py-3" wire:confirm="Are you sure to unarchive this post?" wire:click="unArchive">Unarchived</button>' : '' !!}
        <button wire:click='archive' onclick="return confirm('Are you sure?')"
        class="{{ $post->is_archived ? 'hidden' : 'bg-red-500 px-3 py-3' }}">Archive</button>
    </td>
</tr>
