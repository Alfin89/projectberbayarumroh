<footer class="bg-green-800 text-white">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="col-span-1 lg:col-span-2">
                <h3 class="text-xl font-bold mb-4">Umroh Management</h3>
                <p class="text-green-200">
                    Penyelenggara ibadah umroh dan haji terpercaya dengan pengalaman lebih dari 10 tahun melayani jamaah dari seluruh Indonesia.
                </p>
            </div>
            
            <div>
                <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-green-200 hover:text-white">Home</a></li>
                    <li><a href="{{ route('paket.index') }}" class="text-green-200 hover:text-white">Paket</a></li>
                    <li><a href="{{ route('gallery.index') }}" class="text-green-200 hover:text-white">Gallery</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-green-200 hover:text-white">Blog</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="text-lg font-semibold mb-4">Contact Us</h4>
                <ul class="space-y-2 text-green-200">
                    <li>Jl. Contoh Alamat No. 123</li>
                    <li>Jakarta, Indonesia 12345</li>
                    <li>(021) 12345678</li>
                    <li>info@umrohmanagement.com</li>
                </ul>
            </div>
        </div>
        
        <div class="mt-8 pt-8 border-t border-green-700 text-center text-green-300">
            <p>&copy; {{ date('Y') }} Umroh Management. All rights reserved.</p>
        </div>
    </div>
</footer>