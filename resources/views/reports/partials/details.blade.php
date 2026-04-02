<div class="space-y-8">
    <div class="flex justify-between items-start">
        <div>
            <h2 class="text-3xl font-black text-slate-900 mb-2">{{ $report->title }}</h2>
            <p class="text-slate-500 flex items-center gap-2">
                <i class="bi bi-geo-alt-fill text-emerald-600"></i>
                {{ $report->location_address }}
            </p>
        </div>
        <button onclick="closeModal()"
            class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center hover:bg-slate-200 transition-colors">
            <i class="bi bi-x-lg text-slate-900"></i>
        </button>
    </div>

    @if(!empty($report->images))
        <div class="grid grid-cols-2 gap-4">
            @foreach($report->images as $image)
                <div class="aspect-video rounded-3xl overflow-hidden bg-slate-100">
                    <img src="{{ $image }}" class="w-full h-full object-cover" alt="Road Image">
                </div>
            @endforeach
        </div>
    @endif

    <div class="grid md:grid-cols-3 gap-8 border-y border-slate-100 py-8">
        <div>
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Status</div>
            @php
                $statusColor = match ($report->status) {
                    'resolved' => 'text-emerald-600',
                    'pending' => 'text-amber-500',
                    'in_progress' => 'text-blue-600',
                    default => 'text-slate-600'
                };
            @endphp
            <div class="text-xl font-black {{ $statusColor }} uppercase">{{ str_replace('_', ' ', $report->status) }}
            </div>
        </div>
        <div>
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Category</div>
            <div class="text-xl font-black text-slate-900">{{ $report->category->name }}</div>
        </div>
        <div>
            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Reported On</div>
            <div class="text-xl font-black text-slate-900">{{ $report->created_at->format('M d, Y') }}</div>
        </div>
    </div>

    <div>
        <h4 class="text-xl font-black text-slate-900 mb-4">Description</h4>
        <p class="text-slate-600 leading-relaxed">{{ $report->description }}</p>
    </div>

    @if($report->updates->count() > 0)
        <div>
            <h4 class="text-xl font-black text-slate-900 mb-6">Status Timeline</h4>
            <div class="space-y-6">
                @foreach($report->updates as $update)
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-emerald-500 shadow-lg shadow-emerald-500/50"></div>
                            <div class="w-px flex-1 bg-slate-200 mt-2"></div>
                        </div>
                        <div>
                            <div class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                {{ $update->created_at->format('M d, Y - H:i') }}</div>
                            <p class="text-slate-600 mt-1">{{ $update->comment }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="pt-8">
        <a href="{{ route('reports.show', $report) }}"
            class="inline-flex w-full justify-center items-center px-8 py-5 bg-slate-900 text-white font-black rounded-2xl hover:bg-emerald-600 transition-all duration-300 shadow-xl shadow-slate-900/10">
            VIEW FULL CASE STUDY
        </a>
    </div>
</div>