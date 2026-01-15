@extends("layouts.app")
@section("content")
    <div id="Background"
        class="absolute top-0 w-full h-[230px] rounded-b-[75px] bg-[linear-gradient(180deg,#F2F9E6_0%,#D2EDE4_100%)]">
    </div>
    <div id="TopNav" class="relative flex items-center justify-between px-5 mt-[60px]">
        <a href="details.html"
            class="w-12 h-12 flex items-center justify-center shrink-0 rounded-full overflow-hidden bg-white">
            <i class="bi bi-arrow-left-circle-fill text-[32px]"></i>
        </a>
        <p class="font-semibold">Choose Available Room</p>
        <div class="dummy-btn w-12"></div>
    </div>
    <div id="Header" class="relative flex items-center justify-between gap-2 px-5 mt-[18px]">
        <div class="flex w-full rounded-[30px] border border-[#F1F2F6] p-4 gap-4 bg-white">
            <div class="flex w-[120px] h-[132px] shrink-0 rounded-[30px] bg-[#D9D9D9] overflow-hidden">
                <img src="{{ asset("storage/" . $boarding_house->thumbnail) }}" class="w-full h-full object-cover"
                    alt="icon">
            </div>
            <div class="flex flex-col gap-1 w-full">
                <h1 class="font-semibold text-lg leading-[27px] line-clamp-2 min-h-8">{{ $boarding_house->name }}</h1>
                <div class="flex items-center gap-[3px]">
                    <i class="bi bi-geo-alt-fill text-[32px]" alt="icon"></i>
                    <p class="text-sm text-ngekos-grey">{{ $boarding_house->city->name . " City" }}</p>
                </div>
                <div class="flex items-center gap-[3px]">
                    <i class="bi bi-house-fill text-[32px]" alt="icon"></i>
                    <p class="text-sm text-ngekos-grey">{{ $boarding_house->category->name }}</p>
                </div>
            </div>
        </div>
    </div>
    <form action="cust-info.html" class="relative flex flex-col gap-4 mt-5">
        <h2 class="font-bold px-5">Available Rooms</h2>
        <div id="RoomsContainer" class="flex flex-col gap-4 px-5">
            @foreach ($boarding_house->rooms as $room)
                <label class="relative group">
                    <input type="radio" name="room" class="absolute top-1/2 left-1/2 -z-10 opacity-0" required>
                    <div
                        class="flex rounded-[30px] border border-[#F1F2F6] p-4 gap-4 bg-white hover:border-[#91BF77] group-has-checked:ring-2 group-has-checked:ring-[#91BF77] transition-all duration-300">
                        <div class="flex w-[120px] h-[156px] shrink-0 rounded-[30px] bg-[#D9D9D9] overflow-hidden">
                            <img src="{{ asset("storage/" . $room->images->first()->image) }}"
                                class="w-full h-full object-cover" alt="icon">
                        </div>
                        <div class="flex flex-col gap-3 w-full">
                            <h3 class="font-semibold text-lg leading-[27px]">{{ $room->name }}</h3>
                            <hr class="border-[#F1F2F6]">
                            <div class="flex items-center gap-1.5">
                                <i class="bi bi-people-fill text-[16px]"></i>
                                <p class="text-sm text-ngekos-grey">{{ $room->capacity }} People</p>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <i class="bi bi-box text-[16px]"></i>
                                <p class="text-sm text-ngekos-grey">{{ $room->square_feet }} sqft flat</p>
                            </div>
                            <hr class="border-[#F1F2F6]">
                            <p class="font-semibold text-lg text-ngekos-orange">Rp
                                {{ number_format($room->price_monthly) }}<span
                                    class="text-sm text-ngekos-grey font-normal">/bulan</span></p>
                        </div>
                    </div>
                </label>
            @endforeach
        </div>

        @section("navigation")
        <div id="BottomButton" class="relative flex w-full h-[98px] shrink-0">
            <div class="fixed bottom-[30px] w-full max-w-[640px] px-5 z-10">
                <a href="{{ route('boarding-house.customer-information') }}" class="w-full rounded-full p-[14px_20px] bg-ngekos-orange font-bold text-white text-center">Continue Booking</a>
            </div>
        </div>
        @endsection
    </form>
</div>
@endsection
