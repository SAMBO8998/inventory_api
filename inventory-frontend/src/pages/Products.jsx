import { useState, useEffect } from "react";
import api from "../services/api";
import Navbar from "../components/Navbar";
import ProductForm from "../components/ProductForm";
import ProductList from "../components/ProductList";
function Products() {
    const [products, setProducts] = useState([]);
    const [categories, setCategories] = useState([]);
    const [editProduct, setEditProduct] = useState(null);
    //search
    const [search, setSearch] = useState("");
    //filter category
    const [categoryFilter, setCategoryFilter] = useState("all");
    //show 5 pages
    const [currentPage, setCurrentPage] = useState(1);
    const productsPage = 5;
    //get product 
    const getProducts = async () => {
        try {
            const response = await api.get("/products");
            setProducts(response.data.data);
        } catch (error) {
            console.log(error.response?.data);
        }
    };
    //get category
    const getCategories = async () => {
        try {
            const response = await api.get("/categories");
            setCategories(response.data.data);
        } catch (error) {
            console.log(error.response?.data);
        }
    };
    //fetch api
    useEffect(() => {
        getProducts();
        getCategories();
    }, [])

    const filterProducts = products.filter((product) => {
        const matchSearch = product.name.toLowerCase().includes(search.toLowerCase());

        const matchCategory = categoryFilter === "all" || product.category_id.toString()
        === categoryFilter;
        return matchCategory && matchSearch;
    });
    //show 5 pages
    const indexOfLastProduct = currentPage * productsPage;
    const indexOfFirstProduct = indexOfLastProduct - productsPage;
    const currentProducts = filterProducts.slice(
        indexOfFirstProduct,
        indexOfLastProduct
    );
    const totalPages = Math.ceil(
        filterProducts.length / productsPage
    );
    // Reset Page when Search or Filter
    useEffect(() => {
        setCurrentPage(1);
    }, [search, categoryFilter]);

    return (
        <div className="min-h-screen bg-gray-100">
            <Navbar />
            <div className="p-8">
                <h1 className="text-3xl font-bold mb-6">
                    Product Management
                </h1>
                {/* Add and Edit Product */}
                <ProductForm
                    getProducts={getProducts}
                    editProduct={editProduct}
                    setEditProduct={setEditProduct}
                />
                 {/* Search Product */}
            <input
                type="text"
                placeholder="Search Product..."
                value={search}
                onChange={(e) => setSearch(e.target.value)}
                className="w-full border p-3 rounded-lg mb-4"
            />
            {/* Filter Category */}
            <select
                value={categoryFilter}
                onChange={(e) => setCategoryFilter(e.target.value)}
                className="w-full border p-3 rounded-lg mb-4"
            >
                <option value="all">All Categories</option>
                {categories.map((category) => (
                    <option key={category.id} value={category.id}>
                        {category.name}
                    </option>
                ))}
            </select>
            {/* Product List */}
                <ProductList
                    Products={currentProducts}
                    getProducts={getProducts}
                    setEditProduct={setEditProduct}
                />
                <div className="flex justify-center items-center gap-4 mt-6">
                    <button onClick={() => setCurrentPage(currentPage - 1)}
                        disabled={currentPage === 1}
                        className="bg-gray-600 text-white px-4 py-2 rounded disabled:opacity-50">Previous
                    </button>
                    <span className="font-medium"> Page {currentPage} of {totalPages}</span>
                    <button onClick={() => setCurrentPage(currentPage + 1)}
                        disabled={
                            currentPage >= totalPages ||
                            totalPages === 0
                        }
                        className="bg-blue-600 text-white px-4 py-2 rounded disabled:opacity-50"> Next </button>
                </div>
                {/* Product Count */}
                <p className="text-center text-gray-500 mt-3">
                    Total Products: {filterProducts.length}
                </p>
            </div>
        </div>
    );
}
export default Products;
