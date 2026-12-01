import { useState } from "react";
import { Link } from "react-router-dom";

export default function ManageForms() {
    document.title = 'Manage Forms'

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
                            <Link to="/logout" className="btn bg-white text-primary ms-4">Logout</Link>
                        </li>
                    </ul>
                </div>
            </nav>

            <main>

                <div className="hero py-5 bg-light">
                    <div className="container">
                        <Link to="/create-form" className="btn btn-primary">
                            Create Form
                        </Link>
                    </div>
                </div>

                <div className="list-form py-5">
                    <div className="container">
                        <h6 className="mb-3">List Form</h6>

                        <Link to="/detail-form" className="card card-default mb-3">
                            <div className="card-body">
                                <h5 className="mb-1">Biodata - Web Tech Members</h5>
                                <small className="text-muted">@biodata (limit for 1 response)</small>
                            </div>
                        </Link>

                        <Link to="/detail-form" className="card card-default my-3">
                            <div className="card-body">
                                <h5 className="mb-1">HTML Fundamental - Quiz</h5>
                                <small className="text-muted">@html-fundamental-quiz</small>
                            </div>
                        </Link>

                    </div>
                </div>

            </main>
        </>
    )
}