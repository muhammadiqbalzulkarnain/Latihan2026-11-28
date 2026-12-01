import { useState } from "react";
import { Link } from "react-router-dom";

export default function CreateForm() {
    const [errors, setErrors] = useState();
    const email = window.localStorage.getItem('email');
    document.title = 'Create Form';

    const handleSubmit = (e) => {
        e.preventDefault();
        const name = e.target.name.value
        const slug = e.target.slug.value
        const description = e.target.description.value
        const allowed_domains = e.target.allowed_domains.value
        const limit_response = e.target.limit_response.checked

        CreateForm({ name, slug, description, allowed_domains, limit_response }, email, setErrors);
    }

    return (
        <>
            <nav className="navbar navbar-expand-lg sticky-top bg-primary navbar-dark">
                <div className="container">
                    <Link className="navbar-brand" to="/manage-forms">Formify</Link>
                    <ul className="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li className="nav-item">
                            <Link className="nav-link active" to="/">Administrator</Link>
                        </li>
                        <li className="nav-item">
                            <Link className="btn bg-white text-primary ms-4" to="/logout">
                                Logout
                            </Link>
                        </li>
                    </ul>
                </div>
            </nav>

            <main>
                <div className="hero py-5 bg-light">
                    <div className="container">
                        <h2>Create Form</h2>
                    </div>
                </div>

                <div className="py-5">
                    <div className="container">
                        <div className="row">
                            <div className="col-md-6 col-lg-4">

                                <form onSubmit={handleSubmit}>
                                    <div className="form-group mb-3">
                                        <label htmlFor="name" className="mb-1 text-muted">Form Name</label>
                                        <input type="text" id="name" name="name" className="form-control" autoFocus required />
                                        <p className={'text-danger'}>{errors?.['name']?.[0]}</p>
                                    </div>

                                    <div className="form-group my-3">
                                        <label htmlFor="slug" className="mb-1 text-muted">Form Slug</label>
                                        <input type="text" id="slug" name="slug" className="form-control" required />
                                        <p className={'text-danger'}>{errors?.['slug']?.[0]}</p>
                                    </div>

                                    <div className="form-group my-3">
                                        <label htmlFor="description" className="mb-1 text-muted">Description</label>
                                        <textarea id="description" name="description" rows="4" className="form-control" required></textarea>
                                        <p className={'text-danger'}>{errors?.['description']?.[0]}</p>
                                    </div>

                                    <div className="form-group my-3">
                                        <label htmlFor="allowed-domains" className="mb-1 text-muted">Allowed Domains</label>
                                        <input type="text" id="allowed-domains" name="allowed_domains" className="form-control" required />
                                        <p className={'text-danger'}>{errors?.['allowed_domains']?.[0]}</p>
                                        <div className="form-text">Separate domains using comma ",". Ignore for public access.</div>
                                    </div>

                                    <div className="form-check form-switch" aria-colspan="my-3">
                                        <input type="checkbox" id="limit_one_response" name="limit_one_response" className="form-check-input" role="switch" />
                                        <label className="form-check-label" htmlFor="limit_one_response">Limit to 1 response</label>
                                    </div>

                                    <div className="mt-4">
                                        <button type="submit" className="btn btn-primary">Save</button>
                                    </div>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </>
    )
}