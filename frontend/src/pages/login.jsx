import { useState } from "react";

export default function Login() {
    const [errors, setErrors] = useState()
    document.title = 'Login'

    const handleSubmit = (e) => {
        e.preventDefault();
        const email = e.target.email.value
        const password = e.target.password.value

        Login(email, password, setErrors);
    };

    return (
        <>
            <main>
                <section className="login">
                    <div className="container">
                        <div className="row justify-content-center">
                            <div className="col-lg-5 col-md-6">
                                <h1 className="text-center mb-4">Formify</h1>
                                <div className="card card-default">
                                    <div className="card-body">
                                        <h3 className="mb-3">Login</h3>

                                        <form onSubmit={handleSubmit}>
                                            <div className="form-group my-3">
                                                <label htmlFor="email" className="mb-1 text-muted">Email Address</label>
                                                <input type="email" id="email" name="email" className="form-control" autoFocus 
                                                required />
                                                <p className={'text-danger'}>{errors?.['email']?.[0]}</p>
                                            </div>

                                            <div className="form-group my-3">
                                                <label htmlFor="password" className="mb-1 text-muted">Password</label>
                                                <input type="password" id="password" name="password" className="form-control"
                                                required />
                                                <p className={'text-danger'}>{errors?.['password']?.[0]}</p>
                                            </div>

                                            <div className="mt-4">
                                                <button type="submit" className="btn btn-primary">Login</button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

        </>
    )
}