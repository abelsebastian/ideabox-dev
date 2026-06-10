<div>

    <div class="flex p-6 bg-white border-b">

        <div class="flex-1">

            <div class="text-blue-500 font-medium">
                Dashboard
            </div>

            <div class="mt-2">

                <h2 class="text-3xl font-extrabold">
                    Cluster Applications
                </h2>

                <div class="text-gray-500 mt-1">
                    District:
                    <span class="font-bold">
                        {{ $district }}
                    </span>
                </div>

            </div>

        </div>

    </div>

    <div class="p-8">

        <div class="grid md:grid-cols-2 gap-5">

            <div class="p-5 rounded-md bg-white shadow-md">

                <div class="font-bold mb-5 capitalize text-2xl">
                    Idea Box
                </div>

                <table class="w-full">

                    <tbody class="divide-y">

                        {{-- ALL --}}

                        <tr>

                            <td class="capitalize font-bold py-3">
                                All
                            </td>

                            <td class="text-red-500 font-bold text-center py-3">

                                @if($applications->has('ideabox'))

                                    {{
                                        $applications['ideabox']
                                            ->map(fn($item) => count($item))
                                            ->reduce(fn($carry, $item) => $carry + $item)
                                    }}

                                @else

                                    0

                                @endif

                            </td>

                            <td class="text-right py-3">

                                <a
                                    href="{{ route('cluster.applications.list', ['type' => 'ideabox']) }}"
                                    class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md"
                                >
                                    View
                                </a>

                            </td>

                        </tr>

                        {{-- STATUS WISE --}}

                        @foreach (['pending', 'evaluated', 'expert', 'cohort'] as $status)

                            <tr>

                                <td class="capitalize font-bold py-3">
                                    {{ $status }}
                                </td>

                                <td class="text-red-500 font-bold text-center py-3">

                                    @if($applications->has('ideabox'))

                                        @if($applications['ideabox']->has($status))

                                            {{ $applications['ideabox'][$status]->count() ?? 0 }}

                                        @else

                                            0

                                        @endif

                                    @else

                                        0

                                    @endif

                                </td>

                                <td class="text-right py-3">

                                    <a
                                        href="{{ route('cluster.applications.list', [
                                            'status' => $status,
                                            'type' => 'ideabox'
                                        ]) }}"
                                        class="px-8 py-1 bg-blue-400 text-white rounded-full shadow-md"
                                    >
                                        View
                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>