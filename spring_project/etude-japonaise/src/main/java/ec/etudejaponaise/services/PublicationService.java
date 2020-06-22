package ec.etudejaponaise.services;

import org.springframework.data.domain.Page;

import ec.etudejaponaise.models.Publication;

public interface PublicationService {

	public Publication save(Publication p);
	
	public Page<Publication> findPartial(int page);
	public Publication findById(Long id);
	
	public Publication update(Publication p);
	
	public void deleteById(Long id);

}
