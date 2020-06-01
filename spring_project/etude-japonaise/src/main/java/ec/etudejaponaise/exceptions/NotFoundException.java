package ec.etudejaponaise.exceptions;

import org.springframework.http.HttpStatus;
import org.springframework.web.server.ResponseStatusException;

public class NotFoundException extends ResponseStatusException {

	private static final long serialVersionUID = 1L;

	public NotFoundException(Long id, String clazz) {
		super(HttpStatus.NOT_FOUND, "L'id " + id + " n'a pas été trouvé dans la collection " + clazz);
	}

}
