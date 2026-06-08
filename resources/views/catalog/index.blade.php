@extends('layouts.funshirt')

@section('title', 'Catálogo - FunShirt')

@section('content')

<section class="border-b border-white/10 bg-slate-900">
    <div class="mx-auto max-w-7xl px-6 py-14">
        <p class="mb-3 text-sm font-bold uppercase tracking-widest text-pink-400">
            Catálogo
        </p>

        <h1 class="text-4xl font-black tracking-tight md:text-5xl">
            Escolhe o teu design
        </h1>

        <p class="mt-4 max-w-2xl text-slate-400">
            Explora as imagens disponíveis, filtra por categoria e personaliza a tua t-shirt.
        </p>
    </div>
</section>

<section class="mx-auto max-w-7xl px-6 py-10">

    <form method="GET" action="{{ route('catalog.index') }}"
          class="mb-10 rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">Nome</label>
                <input type="text"
                       name="name"
                       value="{{ request('name') }}"
                       placeholder="Ex: gato"
                       class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white placeholder-slate-500 focus:border-pink-400 focus:ring-pink-400">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">Descrição</label>
                <input type="text"
                       name="description"
                       value="{{ request('description') }}"
                       placeholder="Ex: divertido"
                       class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white placeholder-slate-500 focus:border-pink-400 focus:ring-pink-400">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-300">Categoria</label>
                <select name="category_id"
                        class="w-full rounded-2xl border border-white/10 bg-slate-900 px-4 py-3 text-white focus:border-pink-400 focus:ring-pink-400">
                    <option value="">Todas</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-3">
                <button type="submit"
                        class="w-full rounded-2xl bg-pink-500 px-5 py-3 font-bold text-white shadow-lg shadow-pink-500/30 hover:bg-pink-400">
                    Filtrar
                </button>
            </div>
        </div>
    </form>

    @if($images->count())
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($images as $image)
                <article class="group overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-xl transition hover:-translate-y-1 hover:bg-white/10">

                    <div class="relative flex h-72 items-center justify-center bg-slate-900 p-6">
                        @if($image->image_url)
                            <img
                                src="{{ asset('storage/tshirt_images/' . $image->image_url) }}"
                                alt="{{ $image->name }}"
                                class="max-h-full object-contain transition duration-300 group-hover:scale-105"
                            >
                        @else
                            <span class="text-slate-500">Sem imagem</span>
                        @endif

                        <div class="absolute left-4 top-4 rounded-full bg-slate-950/80 px-3 py-1 text-xs font-bold text-slate-300 backdrop-blur">
                            {{ $image->category?->name ?? 'Sem categoria' }}
                        </div>
                    </div>

                    <div class="p-6">
                        <h2 class="text-xl font-black">
                            {{ $image->name }}
                        </h2>

                        <p class="mt-3 line-clamp-2 min-h-[3rem] text-sm leading-6 text-slate-400">
                            {{ $image->description ?? 'Sem descrição disponível.' }}
                        </p>

                        <a href="{{ route('catalog.show', $image) }}"
                           class="mt-6 flex items-center justify-center rounded-2xl bg-pink-500 px-5 py-3 font-bold text-white shadow-lg shadow-pink-500/20 hover:bg-pink-400">
                            Personalizar t-shirt
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="rounded-3xl border border-white/10 bg-white/5 p-10 text-center">
            <h2 class="text-2xl font-black">Nenhuma imagem encontrada</h2>
            <p class="mt-3 text-slate-400">
                Tenta limpar os filtros ou pesquisar por outro termo.
            </p>
        </div>
    @endif

</section>

@endsection