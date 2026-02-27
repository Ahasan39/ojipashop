<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0">
<channel>
<title>Your Store</title>

@foreach($products as $p)
<item>
<id>{{ $p->id }}</id>
<title>{{ $p->name }}</title>
<description>{{ $p->description }}</description>
<link>{{ url('/product/'.$p->slug) }}</link>
<image_link>{{ asset($p->image) }}</image_link>
<availability>in stock</availability>
<price>{{ $p->new_price }} BDT</price>
</item>
@endforeach

</channel>
</rss>
